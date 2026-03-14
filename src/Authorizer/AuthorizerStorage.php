<?php

namespace PsiMikroskil\Laralibs\Authorizer;

class AuthorizerStorage
{
    protected array $stored_rbac_index = [];

    protected array $stored_account_index = [];

    protected array $stored_rbac_data = [];

    protected array $stored_account_data = [];

    protected int $max_storage_size;

    public function __construct(int $max_storage_size)
    {
        $this->max_storage_size = $max_storage_size;
    }

    public function flush(): void
    {
        $this->stored_account_data = [];
        $this->stored_account_index = [];
        $this->stored_rbac_data = [];
        $this->stored_rbac_index = [];
    }

    public function storeRbacData(string $user_id, string $client_id, array $data): void
    {
        if (!isset($this->stored_rbac_data[$user_id])) {
            $this->stored_rbac_index[] = $user_id;
        }

        $this->stored_rbac_data[$user_id][$client_id] = $data;

        $this->optimizeArrayStorage($this->stored_rbac_data, $this->stored_rbac_index);
    }

    public function optimizeArrayStorage(array &$data, array &$index): void
    {
        $storage_to_clean = floor($this->max_storage_size / 2);


        if (count($data) > $this->max_storage_size) {
            // hapus setengah index dan data lama
            $data_to_remove = array_slice($index, 0, $storage_to_clean);

            foreach ($data_to_remove as $user_id) {
                unset($data[$user_id]);
            }

            $index = array_slice($index, $storage_to_clean);
        }
    }

    public function storeAccountData(string $user_id, array $data): void
    {
        if (!isset($this->stored_account_data[$user_id])) {
            $this->stored_account_index[] = $user_id;
        }

        $this->stored_account_data[$user_id] = $data;

        $this->optimizeArrayStorage($this->stored_account_data, $this->stored_account_index);
    }

    public function rbacDataStored(string $user_id, string $client_id): bool
    {
        return isset($this->stored_rbac_data[$user_id][$client_id]) && is_array($this->stored_rbac_data[$user_id][$client_id]);
    }

    public function accountDataStored(string $user_id): bool
    {
        return isset($this->stored_account_data[$user_id]) && is_array($this->stored_account_data[$user_id]);
    }

    public function getUserAccountData(string $user_id): ?array
    {
        return $this->stored_account_data[$user_id] ?? null;
    }

    public function getUserRbacData(string $user_id, string $client_id): ?array
    {
        return $this->stored_account_data[$user_id][$client_id] ?? null;
    }
}