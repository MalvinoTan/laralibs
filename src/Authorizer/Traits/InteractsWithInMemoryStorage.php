<?php

namespace PsiMikroskil\Laralibs\Authorizer\Traits;

trait InteractsWithInMemoryStorage
{
    protected array $stored_user_data = [];

    protected array $stored_user_index = [];

    protected function storeUserDataOnMemoryStorage(string $user_id, string $client_id, array $results): void
    {
        if (!isset($this->stored_user_data[$user_id])) {
            $this->stored_user_index[] = $user_id;
        }

        $this->stored_user_data[$user_id][$client_id] = $results;

        $memory_storage_size = $this->driver_configuration['memory_storage']['size'] ?? 100;
        $storage_to_clean = floor($memory_storage_size / 2);

        if (count($this->stored_user_index) > $memory_storage_size) {
            // hapus setengah index dan data lama
            $data_to_remove = array_slice($this->stored_user_index, 0, $storage_to_clean);

            foreach ($data_to_remove as $user_id) {
                unset($this->stored_user_data[$user_id]);
            }

            $this->stored_user_index = array_slice($this->stored_user_index, $storage_to_clean);
        }
    }

    protected function isUserDataStoredOnMemory(string $user_id, string $client_id): bool
    {
        return isset($this->stored_user_data[$user_id][$client_id]) && is_array($this->stored_user_data[$user_id][$client_id]);
    }

    protected function getUserDataFromMemoryStorage(string $user_id, string $client_id): null|array
    {
        return $this->stored_user_data[$user_id][$client_id] ?? null;
    }

    protected function flushMemoryStorage(): void
    {
        $this->stored_user_index = [];
        $this->stored_user_data = [];
    }

    protected function isMemoryStorageEnabled(): bool
    {
        return $this->driver_configuration['memory_storage']['enabled'] ?? true;
    }
}