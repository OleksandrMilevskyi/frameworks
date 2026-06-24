<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * REST CRUD API для сутності "Водій" (варіант №47 — Driver).
 */
class DriverController extends Controller
{
    private const FIELD_MAP = [
        'fullName'        => 'full_name',
        'licenseNumber'   => 'license_number',
        'licenseCategory' => 'license_category',
        'phone'           => 'phone',
        'birthDate'       => 'birth_date',
        'hireDate'        => 'hire_date',
        'status'          => 'status',
    ];

    /**
     * GET /api/drivers — список водіїв з опційними фільтрами.
     */
    public function index(Request $request): mixed
    {
        $query = Driver::query();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('licenseCategory')) {
            $query->where('license_category', $request->query('licenseCategory'));
        }

        if ($request->filled('fullName')) {
            $query->where('full_name', 'like', '%' . $request->query('fullName') . '%');
        }

        return response()->json(['data' => $query->orderBy('id')->get()], Response::HTTP_OK);
    }

    /**
     * GET /api/drivers/{id} — один водій за id.
     */
    public function show(string $id): mixed
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return $this->notFound($id);
        }

        return response()->json(['data' => $driver], Response::HTTP_OK);
    }

    /**
     * POST /api/drivers — створити водія.
     */
    public function store(Request $request): mixed
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $validator = validator($requestData, [
            'fullName'        => 'required|string|max:255',
            'licenseNumber'   => 'required|string|max:50|unique:drivers,license_number',
            'licenseCategory' => 'required|string|max:10',
            'phone'           => 'required|string|max:20',
            'birthDate'       => 'required|date',
            'hireDate'        => 'required|date',
            'status'          => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(
                ['data' => ['error' => $validator->errors()]],
                Response::HTTP_BAD_REQUEST
            );
        }

        $driver = Driver::create([
            'full_name'        => $requestData['fullName'],
            'license_number'   => $requestData['licenseNumber'],
            'license_category' => $requestData['licenseCategory'],
            'phone'            => $requestData['phone'],
            'birth_date'       => $requestData['birthDate'],
            'hire_date'        => $requestData['hireDate'],
            'status'           => $requestData['status'] ?? 'active',
        ]);

        return response()->json(['data' => $driver], Response::HTTP_CREATED);
    }

    /**
     * PATCH /api/drivers/{id} — часткове оновлення водія.
     */
    public function update(string $id, Request $request): mixed
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return $this->notFound($id);
        }

        $requestData = json_decode($request->getContent(), true) ?? [];

        $update = [];
        foreach (self::FIELD_MAP as $input => $column) {
            if (array_key_exists($input, $requestData)) {
                $update[$column] = $requestData[$input];
            }
        }

        $driver->update($update);

        return response()->json(['data' => $driver], Response::HTTP_OK);
    }

    /**
     * DELETE /api/drivers/{id} — видалити водія.
     */
    public function destroy(string $id): mixed
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return $this->notFound($id);
        }

        $driver->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

    private function notFound(string $id): mixed
    {
        return response()->json(
            ['data' => ['error' => 'Не знайдено водія з id ' . $id]],
            Response::HTTP_NOT_FOUND
        );
    }
}
