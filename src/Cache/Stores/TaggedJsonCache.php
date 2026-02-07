<?php

namespace PsiMikroskil\Laralibs\Cache\Stores;

use Closure;
use DateInterval;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use PsiMikroskil\Laralibs\Cache\Exceptions\InvalidCacheKeyException;
use PsiMikroskil\Laralibs\Cache\Exceptions\PayloadFileNotFoundException;
use Psr\SimpleCache\InvalidArgumentException;
use Throwable;

class TaggedJsonCache extends \Illuminate\Cache\Repository implements Repository
{
    protected array $tags;

    public function __construct(JsonCacheStore $store, array $tags)
    {
        parent::__construct($store);

        $this->store = $store;
        $this->tags = $tags;
    }

    /**
     * Persists data in the cache, uniquely referenced by a key with an optional expiration TTL time.
     *
     * @param string $key The key of the item to store.
     * @param mixed $value The value of the item to store, must be serializable.
     * @param null|int|DateInterval $ttl Optional. The TTL value of this item. If no value is sent and
     *                                      the driver supports TTL then the library may set a default value
     *                                      for it or let the driver take care of that.
     *
     * @return bool True on success and false on failure.
     *
     * @throws InvalidArgumentException|FileNotFoundException
     *   MUST be thrown if the $key string is not a legal value.
     */
    public function set($key, $value, $ttl = null): bool
    {
        return $this->put($key, $value, $ttl);
    }

    /**
     * Store an item in the cache.
     *
     * @param string $key
     * @param mixed $value
     * @param DateTimeInterface|DateInterval|int|null $ttl
     * @return bool
     * @throws FileNotFoundException
     */
    public function put($key, $value, $ttl = null): bool
    {
        $this->validateKey($key);

        $seconds = $this->normalizeTtl($ttl);
        if ($this->store->put($key, $value, $seconds)) {
            $this->addKeyToTags($key);
            return true;
        }
        return false;
    }

    private function validateKey(string $key): void
    {
        if ($key === '') {
            throw new InvalidCacheKeyException('CacheStore key must not be an empty string.');
        }

        if (preg_match('/[{}()\/@]/', $key)) {
            throw new InvalidCacheKeyException('CacheStore key contains reserved characters "{}()/\@".');
        }
    }

    protected function normalizeTtl($ttl): int
    {
        if ($ttl instanceof DateInterval) {
            return (new DateTimeImmutable)->add($ttl)->getTimestamp() - time();
        }

        return is_null($ttl) ? $this->store::TEN_YEARS_IN_SECONDS : (int)$ttl;
    }

    /**
     * Store an item in the cache if the key does not exist.
     *
     * @param string $key
     * @param mixed $value
     * @param DateTimeInterface|DateInterval|int|null $ttl
     * @return bool
     * @throws InvalidArgumentException|PayloadFileNotFoundException|Throwable
     */
    public function add($key, $value, $ttl = null): bool
    {
        if (!$this->has($key)) {
            return $this->put($key, $value, $ttl);
        }
        return false;
    }

    /**
     * Determines whether an item is present in the cache.
     *
     * NOTE: It is recommended that has() is only to be used for cache warming type purposes
     * and not to be used within your live applications operations for get/set, as this method
     * is subject to a race condition where your has() will return true and immediately after,
     * another script can remove it making the state of your app out of date.
     *
     * @param string|array $key The cache item key.
     *
     * @return bool
     *
     * @throws InvalidArgumentException|PayloadFileNotFoundException|Throwable
     *   MUST be thrown if the $key string is not a legal value.
     */
    public function has($key): bool
    {
        $this->validateKey($key);

        return $this->store->get($key) !== null;
    }

    /**
     * Fetches a value from the cache.
     *
     * @param array|string $key The unique key of this item in the cache.
     * @param mixed $default Default value to return if the key does not exist.
     *
     * @return mixed The value of the item from the cache, or $default in case of cache miss.
     *
     * @throws InvalidArgumentException|PayloadFileNotFoundException|Throwable
     *   MUST be thrown if the $key string is not a legal value.
     */
    public function get($key, mixed $default = null): mixed
    {
        $this->validateKey($key);

        return $this->store->get($key) ?? ($default instanceof Closure ? $default() : $default);
    }

    /**
     * @param string $key
     * @return void
     * @throws FileNotFoundException
     */
    private function addKeyToTags(string $key): void
    {
        foreach ($this->tags as $tag) {
            $this->addKeyToTag($tag, $key);
        }
    }

    /**
     * @param string $tag
     * @param string $key
     * @return void
     * @throws FileNotFoundException
     */
    private function addKeyToTag(string $tag, string $key): void
    {
        $this->validateKey($key);
        $path = $this->resolveTagFilePath($tag);
        $keys = $this->readTagIndexFile($path);

        // Use the hash as the key to prevent duplicates and for quick lookups.
        $keys[sha1($key)] = $key;

        $this->writeTagIndex($path, $keys);
    }

    private function resolveTagFilePath(string $tag): string
    {
        return $this->store->tags_dir . '/' . sha1($tag) . '.json';
    }

    /**
     * @param string $path
     * @return array
     * @throws FileNotFoundException
     */
    private function readTagIndexFile(string $path): array
    {
        if (!$this->store->file->exists($path)) {
            return [];
        }

        $content = $this->store->file->get($path);
        return json_decode($content, true) ?: [];
    }

    private function writeTagIndex(string $path, array $keys): void
    {
        $this->store->file->put($path, json_encode($keys));
    }

    /**
     * Wipes clean the entire cache's keys.
     *
     * @return bool True on success and false on failure.
     * @throws FileNotFoundException
     */
    public function clear(): bool
    {
        foreach ($this->tags as $tag) {
            $tagPath = $this->resolveTagFilePath($tag);
            $keys = $this->readTagIndexFile($tagPath);

            foreach ($keys as $key) {
                $this->store->forget($key);
            }

            $this->store->file->delete($tagPath);
        }

        return true;
    }

    /**
     * Remove an item from the cache.
     *
     * @param string $key
     * @return bool
     */
    public function forget($key): bool
    {
        $this->validateKey($key);

        return $this->store->forget($key);
    }

    /**
     * Delete an item from the cache by its unique key.
     *
     * @param array|string $key The unique cache key of the item to delete.
     *
     * @return bool True if the item was successfully removed. False if there was an error.
     *
     * @throws InvalidArgumentException
     *   MUST be thrown if the $key string is not a legal value.
     */
    public function delete($key): bool
    {
        return $this->forget($key);
    }

    /**
     * Obtains multiple cache items by their unique keys.
     *
     * @param iterable<string> $keys A list of keys that can be obtained in a single operation.
     * @param mixed $default Default value to return for keys that do not exist.
     *
     * @return iterable<string, mixed> A list of key => value pairs. Cache keys that do not exist or are stale will have $default as value.
     *
     * @throws InvalidArgumentException|Throwable
     *   MUST be thrown if $keys is neither an array nor a Traversable,
     *   or if any of the $keys are not a legal value.
     */
    public function getMultiple($keys, mixed $default = null): iterable
    {
        $keys = is_array($keys) ? $keys : iterator_to_array($keys);

        foreach ($keys as $key) {
            $this->validateKey($key);
        }

        return $this->store->many($keys);
    }

    /**
     * Persists a set of key => value pairs in the cache, with an optional TTL.
     *
     * @param iterable $values A list of key => value pairs for a multiple-set operation.
     * @param null|int|DateInterval $ttl Optional. The TTL value of this item. If no value is sent and
     *                                       the driver supports TTL then the library may set a default value
     *                                       for it or let the driver take care of that.
     *
     * @return bool True on success and false on failure.
     *
     * @throws InvalidArgumentException|FileNotFoundException
     *   MUST be thrown if $values is neither an array nor a Traversable,
     *   or if any of the $values are not a legal value.
     */
    public function setMultiple($values, $ttl = null): bool
    {
        $stored_keys = [];

        foreach ($values as $key => $value) {
            $this->validateKey($key);
            if (!$this->put($key, $value, $ttl)) {
                // Rollback: Delete successfully stored keys if a subsequent one fails.
                foreach ($stored_keys as $stored_key) {
                    $this->forget($stored_key);
                }
                return false;
            } else {
                $stored_keys[] = $key;
            }
        }
        return true;
    }

    /**
     * Deletes multiple cache items in a single operation.
     *
     * @param iterable<string> $keys A list of string-based keys to be deleted.
     *
     * @return bool True if the items were successfully removed. False if there was an error.
     *
     * @throws InvalidArgumentException
     *   MUST be thrown if $keys is neither an array nor a Traversable,
     *   or if any of the $keys are not a legal value.
     */
    public function deleteMultiple($keys): bool
    {
        $success = true;
        $keys = is_array($keys) ? $keys : iterator_to_array($keys);
        foreach ($keys as $key) {
            $this->validateKey($key);
            if (!$this->forget($key)) {
                $success = false;
            }
        }
        return $success;
    }

    /**
     * Retrieve an item from the cache and delete it.
     *
     * @template TCacheValue
     *
     * @param array|string $key
     * @param TCacheValue|(Closure(): TCacheValue) $default
     * @return (TCacheValue is null ? mixed : TCacheValue)
     * @throws InvalidArgumentException|PayloadFileNotFoundException|Throwable
     */
    public function pull($key, $default = null): mixed
    {
        $this->validateKey($key);

        return tap($this->get($key, $default), function () use ($key) {
            $this->forget($key);
        });
    }

    /**
     * Increment the value of an item in the cache.
     *
     * @param string $key
     * @param mixed $value
     * @return int|bool
     * @throws Throwable
     */
    public function increment($key, $value = 1): bool|int
    {
        $this->validateKey($key);

        return $this->store->increment($key, $value);
    }

    /**
     * Decrement the value of an item in the cache.
     *
     * @param string $key
     * @param mixed $value
     * @return int|bool
     * @throws Throwable
     */
    public function decrement($key, $value = 1): bool|int
    {
        $this->validateKey($key);

        return $this->store->decrement($key, $value);
    }

    /**
     * Get an item from the cache, or execute the given Closure and store the result.
     *
     * @template TCacheValue
     *
     * @param string $key
     * @param DateTimeInterface|DateInterval|Closure|int|null $ttl
     * @param Closure(): TCacheValue $callback
     * @return TCacheValue
     * @throws InvalidArgumentException|PayloadFileNotFoundException|Throwable
     */
    public function remember($key, $ttl, Closure $callback)
    {
        $value = $this->get($key);

        if (!is_null($value)) {
            return $value;
        }

        $this->put($key, $value = $callback(), $ttl);

        return $value;
    }

    /**
     * Get an item from the cache, or execute the given Closure and store the result forever.
     *
     * @template TCacheValue
     *
     * @param string $key
     * @param Closure(): TCacheValue $callback
     * @return TCacheValue
     * @throws InvalidArgumentException|PayloadFileNotFoundException|Throwable
     */
    public function sear($key, Closure $callback)
    {
        return $this->rememberForever($key, $callback);
    }

    /**
     * Get an item from the cache, or execute the given Closure and store the result forever.
     *
     * @template TCacheValue
     *
     * @param string $key
     * @param Closure(): TCacheValue $callback
     * @return TCacheValue
     * @throws InvalidArgumentException|PayloadFileNotFoundException|Throwable
     */
    public function rememberForever($key, Closure $callback)
    {
        $value = $this->get($key);

        if (!is_null($value)) {
            return $value;
        }

        $this->forever($key, $value = $callback());

        return $value;
    }

    /**
     * Store an item in the cache indefinitely.
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     * @throws FileNotFoundException
     */
    public function forever($key, $value): bool
    {
        if ($this->store->forever($key, $value)) {
            $this->addKeyToTags($key);
            return true;
        }
        return false;
    }

    /**
     * Get the cache store implementation.
     *
     * @return Store
     */
    public function getStore(): Store
    {
        return $this->store;
    }
}