<?php

namespace App\Http\Controllers;

use App\Services\EmployeeApi;
use Illuminate\Http\Request;
use RuntimeException;

class EmployeeController extends Controller
{
    public function __construct(private EmployeeApi $api) {}

    public function index()
    {
        try {
            return view('index', ['rows' => $this->api->all(), 'error' => null]);
        } catch (RuntimeException $e) {
            return view('index', ['rows' => [], 'error' => $e->getMessage()]);
        }
    }

    public function create()
    {
        return $this->form(['name' => '', 'salary' => '', 'age' => ''], '/employees');
    }

    public function store(Request $request)
    {
        return $this->submit($request, '/employees', fn ($d) => $this->api->create($d), 'Data ditambahkan.');
    }

    public function show($id)
    {
        return view('show', ['row' => $this->findOrFail($id)]);
    }

    public function edit($id)
    {
        return $this->form($this->findOrFail($id), "/employees/$id/update");
    }

    public function update(Request $request, $id)
    {
        $this->findOrFail($id);
        return $this->submit($request, "/employees/$id/update", fn ($d) => $this->api->update((int) $id, $d), 'Perubahan disimpan.');
    }

    public function destroy($id)
    {
        $this->findOrFail($id);
        try {
            $this->api->delete((int) $id);
            $_SESSION['flash'] = 'Data dihapus.';
        } catch (RuntimeException $e) {
            $_SESSION['flash'] = $e->getMessage();
        }
        return redirect('/');
    }

    private function findOrFail($id): array
    {
        try {
            $row = $this->api->find((int) $id);
        } catch (RuntimeException $e) {
            abort(503, $e->getMessage());
        }
        return $row ?? abort(404, 'Data tidak ditemukan.');
    }

    private function form(array $row, string $action, ?string $error = null)
    {
        return view('form', compact('row', 'action', 'error'));
    }

    private function submit(Request $request, string $action, callable $save, string $message)
    {
        $data = [
            'name' => trim((string) $request->input('name')),
            'salary' => (string) $request->input('salary'),
            'age' => (string) $request->input('age'),
        ];
        if ($data['name'] === '' || !ctype_digit($data['salary']) || !ctype_digit($data['age'])) {
            return $this->form($data, $action, 'Nama wajib diisi, gaji dan umur harus angka.');
        }
        try {
            $save($data);
        } catch (RuntimeException $e) {
            return $this->form($data, $action, $e->getMessage());
        }
        $_SESSION['flash'] = $message;
        return redirect('/');
    }
}
