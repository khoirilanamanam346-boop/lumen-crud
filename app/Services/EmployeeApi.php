<?php

namespace App\Services;

use GuzzleHttp\Client;
use RuntimeException;

/**
 * API: dummyjson.com/users. Tambah/edit/hapus hanya simulasi di server,
 * jadi hasilnya dicatat di storage/app/employees.json.
 */
class EmployeeApi
{
    private function call(string $method, string $path, array $data = []): array
    {
        try {
            $client = new Client([
                'base_uri' => env('API_URL', 'https://dummyjson.com/'),
                'timeout' => 15,
            ]);
            $response = $client->request($method, $path, $data ? ['json' => $data] : []);
            return json_decode((string) $response->getBody(), true) ?: [];
        } catch (\Exception $e) {
            throw new RuntimeException('API gagal: ' . $e->getMessage());
        }
    }

    private function file(): string
    {
        return storage_path('app/employees.json');
    }

    private function save(array $rows): void
    {
        file_put_contents($this->file(), json_encode($rows), LOCK_EX);
    }

    private function payload(array $d): array
    {
        return ['firstName' => $d['name'], 'age' => (int) $d['age'], 'salary' => (int) $d['salary']];
    }

    public function all(): array
    {
        if (is_file($this->file())) {
            return json_decode(file_get_contents($this->file()), true) ?: [];
        }
        $rows = [];
        foreach ($this->call('GET', 'users?limit=20')['users'] ?? [] as $u) {
            $rows[$u['id']] = [
                'id' => $u['id'],
                'name' => $u['firstName'] . ' ' . $u['lastName'],
                'salary' => 0, // API ini tidak punya data gaji
                'age' => $u['age'],
            ];
        }
        $this->save($rows);
        return $rows;
    }

    public function find(int $id): ?array
    {
        return $this->all()[$id] ?? null;
    }

    public function create(array $data): void
    {
        $rows = $this->all();
        $this->call('POST', 'users/add', $this->payload($data));
        $id = $rows ? max(array_keys($rows)) + 1 : 1;
        $rows[$id] = ['id' => $id, 'local' => true] + $data;
        $this->save($rows);
    }

    public function update(int $id, array $data): void
    {
        $rows = $this->all();
        $local = !empty($rows[$id]['local']);
        // Data buatan sendiri tidak ada di server, jadi tidak dikirim
        if (!$local) {
            $this->call('PUT', "users/$id", $this->payload($data));
        }
        $rows[$id] = ['id' => $id, 'local' => $local] + $data;
        $this->save($rows);
    }

    public function delete(int $id): void
    {
        $rows = $this->all();
        if (empty($rows[$id]['local'])) {
            $this->call('DELETE', "users/$id");
        }
        unset($rows[$id]);
        $this->save($rows);
    }
}