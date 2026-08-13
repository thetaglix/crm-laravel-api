<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = App::with(['modules'])->latest()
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
        $rows = App::query()
            ->where('active', 1)
            ->latest()
            ->get();

        return response()->json([
            'status' => 200,
            'message' => 'Data received successfully',
            'data' => $rows,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('apps', 'public');
        } elseif ($request->has('icon')) {
            $data['icon'] = $request->input('icon');
        }

        $module_ids = [];
        if ($request->has('module_ids')) {
            $input = $request->input('module_ids');
            $module_ids = is_array($input) ? $input : json_decode($input, true);
        }

        $row = App::create(array_intersect_key($data, array_flip((new App())->getFillable())));

        if (!empty($module_ids)) {
            $row->modules()->sync($module_ids);
        }

        $row->load('modules');

        return response()->json([
            'status'  => 200,
            'message' => 'App created successfully',
            'data'    => $row,
        ]);
    }


    private function findRow($id, $withTrashed = true)
    {
        $query = App::query();
        if ($withTrashed) {
            $query->withTrashed();
        }
        return $query->where('id', $id)->orWhere('uid', $id)->firstOrFail();
    }

    /**
     * Display the specified resource.
     */
    public function show($uid)
    {
        $row = App::with(['modules'])->where('uid', $uid)->firstOrFail();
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

        $row = App::where('uid', $uid)->firstOrFail();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('apps/icons', 'public');
        } elseif ($request->has('icon')) {
            $data['icon'] = $request->input('icon');
        }

        $row->update(array_intersect_key($data, array_flip((new App())->getFillable())));

        $module_ids = [];
        if ($request->has('module_ids')) {
            $input = $request->input('module_ids');
            $module_ids = is_array($input) ? $input : json_decode($input, true);
        }

        $row->modules()->sync($module_ids);
        $row->load('modules');

        return response()->json([
            'status'  => 200,
            'message' => 'App updated successfully',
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
            App::where('id', $id)->delete();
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
            App::where('id', $id)->restore();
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
            App::where('id', $id)->forceDelete();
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
