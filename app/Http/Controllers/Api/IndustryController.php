<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndustryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Industry::with(['solutions'])->latest()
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
        $rows = Industry::query()
            ->where('active', 1)
            ->latest()
            ->get();

        return response()->json([
            'status'  => 200,
            'message' => 'Data received successfully',
            'data'    => $rows,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('industries/icons', 'public');
        } elseif ($request->has('icon')) {
            $data['icon'] = $request->input('icon');
        }

        $solution_ids = [];
        if ($request->has('solution_ids')) {
            $input = $request->input('solution_ids');
            $solution_ids = is_array($input) ? $input : json_decode($input, true);
        }

        $row = Industry::create(array_intersect_key($data, array_flip((new Industry())->getFillable())));

        if (!empty($solution_ids)) {
            $row->solutions()->sync($solution_ids);
        }

        $row->load('solutions');

        return response()->json([
            'status'  => 200,
            'message' => 'Industry created successfully',
            'data'    => $row,
        ]);
    }

    private function findRow($id, $withTrashed = true)
    {
        $query = Industry::query();
        if ($withTrashed) {
            $query->withTrashed();
        }
        if (is_numeric($id)) {
            $query->where('id', $id);
        } else {
            $query->where('uid', $id);
        }
        return $query->firstOrFail();
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $row = Industry::with(['solutions'])->where('uid', $id)->firstOrFail();
        return response()->json([
            'status'  => 200,
            'message' => 'Data received successfully',
            'data'    => $row,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $row = Industry::where('uid', $id)->firstOrFail();
        $data = $request->all();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('industries/icons', 'public');
        } elseif ($request->has('icon')) {
            $data['icon'] = $request->input('icon');
        }

        $row->update(array_intersect_key($data, array_flip((new Industry())->getFillable())));

        $solution_ids = [];
        if ($request->has('solution_ids')) {
            $input = $request->input('solution_ids');
            $solution_ids = is_array($input) ? $input : json_decode($input, true);
        }

        $row->solutions()->sync($solution_ids);
        $row->load('solutions');

        return response()->json([
            'status'  => 200,
            'message' => 'Industry updated successfully',
            'data'    => $row,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
     * Remove the specified resource from storage.
     */
    public function trash($id)
    {
        DB::beginTransaction();
        try {
            Industry::where('id', $id)->delete();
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
            Industry::where('id', $id)->restore();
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
            Industry::where('id', $id)->forceDelete();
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
