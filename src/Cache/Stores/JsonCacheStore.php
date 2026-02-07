<?php

namespace PsiMikroskil\Laralibs\Cache\Stores;

use Illuminate\Cache\TaggableStore;
use Illuminate\Filesystem\Filesystem;
use PsiMikroskil\Laralibs\Cache\Exceptions\PayloadFileNotFoundException;
use Throwable;

/**
 * The core implementation of the file-based cache driver.
 * This class handles all the fundamental I/O operations for storing, retrieving,
 * and deleting cache files from the disk.
 */
class JsonCacheStore extends TaggableStore
{
    /**
     * The default duration for items stored "forever", equivalent to 10 years.
     */
    public const TEN_YEARS_IN_SECONDS = 315360000;

    /**
     * The Filesystem instance for disk interactions.
     *
     * @var Filesystem
     */
    public Filesystem $file;
    /**
     * The full path to the directory storing tag index files.
     *
     * @var string
     */
    public string $tags_dir;
    /**
     * The main directory where all cache files are stored.
     *
     * @var string
     */
    protected string $path;
    /**
     * The full path to the directory storing cache data files.
     *
     * @var string
     */
    protected string $data_dir;
    /**
     * The prefix to be prepended to all cache keys.
     *
     * @var string|null
     */
    protected ?string $cache_key_prefix;

    /**
     * Create a new Cache Store instance.
     *
     * @param Filesystem $filesystem
     * @param string $path
     * @param string|null $cache_key_prefix
     */
    public function __construct(Filesystem $filesystem, string $path, ?string $cache_key_prefix)
    {
        $this->file = $filesystem;
        $this->path = $path;
        $this->data_dir = $path . '/data';
        $this->tags_dir = $path . '/tags';
        $this->cache_key_prefix = $cache_key_prefix;

        if (!$this->file->isDirectory($this->data_dir)) {
            $this->file->makeDirectory($this->data_dir, 0777, true, true);
        }
        if (!$this->file->isDirectory($this->tags_dir)) {
            $this->file->makeDirectory($this->tags_dir, 0777, true, true);
        }
    }

    /**
     * Retrieve multiple items from the cache by their keys.
     *
     * @param array<string> $keys
     * @return array
     * @throws Throwable
     */
    public function many(array $keys): array
    {
        $results = [];
        foreach ($keys as $key) {
            $results[$key] = $this->get($key);
        }
        return $results;
    }

    /**
     * Retrieve an item from the cache by its key.
     *
     * @param string $key
     * @return mixed
     * @throws Throwable
     */
    public function get($key): mixed
    {
        $payload = $this->getPayload($key);
        return $payload['data'] ?? null;
    }

    /**
     * Retrieve the raw payload from a cache file, including data and expiration time.
     * This method will also delete the file if it has expired (lazy cleanup).
     *
     * @param string $key
     * @return array|null
     * @throws PayloadFileNotFoundException
     */
    public function getPayload(string $key): ?array
    {
        $cache_file_path = $this->resolveCacheFilePath($key);

        try {
            if (!$this->file->exists($cache_file_path)) {
                return null;
            }

            $contents = $this->file->get($cache_file_path, true);
            $data = unserialize($contents);

            if (time() >= $data['expire']) {
                $this->forget($key);
                return null;
            }

            return $data;
        } catch (Throwable $e) {
            throw new PayloadFileNotFoundException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }

    /**
     * Convert a cache key into its absolute file path.
     *
     * @param string $key
     * @return string
     */
    protected function resolveCacheFilePath(string $key): string
    {
        $hashed_key = sha1($this->getPrefix() . $key);
        $first_sub_dir = substr($hashed_key, 0, 2);
        $second_sub_dir = substr($hashed_key, 2, 2);

        return $this->data_dir . '/' . $first_sub_dir . '/' . $second_sub_dir . '/' . $hashed_key;
    }

    /**
     * Get the prefix used for all cache keys.
     *
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->cache_key_prefix ?? '';
    }

    /**
     * Remove an item from the cache.
     *
     * @param string $key
     * @return bool
     */
    public function forget($key): bool
    {
        $path = $this->resolveCacheFilePath($key);

        if ($this->file->exists($path)) {
            return $this->file->delete($path);
        }

        return true;
    }

    /**
     * Store multiple items in the cache for a given number of seconds.
     *
     * @param array $values
     * @param int $seconds
     * @return bool
     */
    public function putMany(array $values, $seconds): bool
    {
        $stored_keys = [];

        foreach ($values as $key => $value) {
            if (!$this->put($key, $value, $seconds)) {
                // Rollback: Delete successfully stored keys if a subsequent one fails.
                foreach ($stored_keys as $stored_key) {
                    $this->forget($stored_key);
                }

                return false;
            }
            $stored_keys[] = $key;
        }
        return true;
    }

    /**
     * Store an item in the cache for a given number of seconds.
     *
     * @param string $key
     * @param mixed $value
     * @param int $seconds
     * @return bool
     */
    public function put($key, $value, $seconds): bool
    {
        $path = $this->resolveCacheFilePath($key);
        $directory = dirname($path);

        if (!$this->file->isDirectory($directory)) {
            $this->file->makeDirectory($directory, 0777, true, true);
        }

        $payload = [
            'data' => $value,
            'expire' => time() + $seconds,
        ];

        return $this->file->put($path, serialize($payload), true) !== false;
    }

    /**
     * Decrement the value of an item in the cache.
     *
     * @param string $key
     * @param int $value
     * @return int|bool
     * @throws Throwable
     */
    public function decrement($key, $value = 1): bool|int
    {
        return $this->increment($key, $value * -1);
    }

    /**
     * Increment the value of an item in the cache.
     *
     * @param string $key
     * @param int $value
     * @return int|bool
     * @throws Throwable
     */
    public function increment($key, $value = 1): bool|int
    {
        $current_value = $this->get($key);
        $new_value = (int)$current_value + $value;

        $payload = $this->getPayload($key);

        if (is_null($payload)) {
            return $this->forever($key, $new_value) ? $new_value : false;
        }

        $remaining_seconds = $payload['expire'] - time();

        if ($remaining_seconds <= 0) {
            return $this->forever($key, $new_value) ? $new_value : false;
        }

        return $this->put($key, $new_value, $remaining_seconds) ? $new_value : false;
    }

    /**
     * Store an item in the cache indefinitely.
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     */
    public function forever($key, $value): bool
    {
        return $this->put($key, $value, self::TEN_YEARS_IN_SECONDS);
    }

    /**
     * Remove all items from the cache, including data and tag indexes.
     *
     * @return bool
     */
    public function flush(): bool
    {
        try {
            $this->file->deleteDirectory($this->data_dir, true);
            $this->file->deleteDirectory($this->tags_dir, true);

            $this->file->makeDirectory($this->data_dir, 0777, true, true);
            $this->file->makeDirectory($this->tags_dir, 0777, true, true);
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Begin a new tagged cache operation.
     * Returns a contextual Repository instance that will apply tags
     * to all subsequent write operations.
     *
     * @param array|mixed $names
     * @return TaggedJsonCache
     */
    public function tags($names): TaggedJsonCache
    {
        return new TaggedJsonCache($this, (array)$names);
    }
}
