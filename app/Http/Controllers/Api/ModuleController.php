<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Module::with(['apps'])->latest()
            ->withTrashed()
            ->get();

        return response()->json([
            'status'  => 200,
            'message' => 'Data received successfully',
            'data'    => $rows,
        ]);
    }

    public function getForDropdown()
    {
        $rows = Module::query()
            ->where('active', 1)
            ->latest()
            ->get();

        return response()->json([
            'status' => 200,
            'message' => 'Data received successfully',
            'data' => $rows,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('apps', 'public');
        } elseif ($request->has('icon')) {
            $data['icon'] = $request->input('icon');
        }

        $row = Module::create(array_intersect_key($data, array_flip((new Module())->getFillable())));

        return response()->json([
            'status'  => 200,
            'message' => 'Module created successfully',
            'data'    => $row,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($uid)
    {
        $row = Module::where('uid', $uid)->firstOrFail();
        return response()->json([
            'status'  => 200,
            'message' => '',
            'data'    => $row,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $uid)
    {
        $data = $request->all();

        $row = Module::where('uid', $uid)->firstOrFail();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('apps/icons', 'public');
        } elseif ($request->has('icon')) {
            $data['icon'] = $request->input('icon');
        }

        $row->update(array_intersect_key($data, array_flip((new Module())->getFillable())));

        return response()->json([
            'status'  => 200,
            'message' => 'Module updated successfully',
            'data'    => $row,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function trash($id)
    {
        DB::beginTransaction();
        try {
            Module::where('id', $id)->delete();
            DB::commit();
            return response()->json([
                'status'  => 200,
                'message' => 'Record has been moved to trash successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'message' => 'An error occurred while deleting the record.',
            ], 500);
        }
    }

    public function restore($id)
    {
        DB::beginTransaction();
        try {
            Module::where('id', $id)->restore();
            DB::commit();
            return response()->json([
                'status'  => 200,
                'message' => 'Record has been restored successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'message' => 'Unable to restore record: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            Module::where('id', $id)->forceDelete();
            DB::commit();
            return response()->json([
                'status'  => 200,
                'message' => 'Record deleted permanently.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'message' => 'Unable to delete record: ' . $e->getMessage(),
            ], 500);
        }
    }
}
