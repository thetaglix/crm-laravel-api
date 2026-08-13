<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Solution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Solution::with(['apps'])->latest()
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
        $rows = Solution::query()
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

        $app_ids = [];
        if ($request->has('app_ids')) {
            $input = $request->input('app_ids');
            $app_ids = is_array($input) ? $input : json_decode($input, true);
        }

        $row = Solution::create(array_intersect_key($data, array_flip((new Solution())->getFillable())));

        if (!empty($app_ids)) {
            $row->apps()->sync($app_ids);
        }

        $row->load('apps');

        return response()->json([
            'status'  => 200,
            'message' => 'Solution created successfully',
            'data'    => $row,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Solution $solution)
    {
        $row = Solution::with(['apps'])->where('uid', $solution->uid)->firstOrFail();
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

        $row = Solution::where('uid', $uid)->firstOrFail();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('apps/icons', 'public');
        } elseif ($request->has('icon')) {
            $data['icon'] = $request->input('icon');
        }

        $row->update(array_intersect_key($data, array_flip((new Solution())->getFillable())));

        $app_ids = [];
        if ($request->has('app_ids')) {
            $input = $request->input('app_ids');
            $app_ids = is_array($input) ? $input : json_decode($input, true);
        }

        $row->apps()->sync($app_ids);
        $row->load('apps');

        return response()->json([
            'status'  => 200,
            'message' => 'Solution updated successfully',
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
            Solution::where('id', $id)->delete();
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
            Solution::where('id', $id)->restore();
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
            Solution::where('id', $id)->forceDelete();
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
