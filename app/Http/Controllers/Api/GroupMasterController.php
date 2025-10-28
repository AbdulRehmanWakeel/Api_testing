<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GroupMaster;

class GroupMasterController extends Controller
{
    public function index(){
        $groups = GroupMaster::orderBy('ID', 'desc')->get();
        return response()->json(['success' => true, 'data' => $groups]);
    }

    public function show($id){
        $group = GroupMaster::find($id);
        if(!$group){
            return response()->json(['success'=>false, 'message'=>'group not found'], 404);

        }
        return response()->json(['success'=>true, 'data'=>$group]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'GroupID' => 'nullable|string|max:10',
            'Description' => 'nullable|string|max:30',
            'Selected' => 'nullable|string|max:1',
            'CreatedBy' => 'nullable|integer',
            'CreatedOn' => 'nullable|date',
            'LastChangedBy' => 'nullable|integer',
            'LastChangedOn' => 'nullable|date',
            'user_id' => 'nullable|integer',
            'third_party_id' => 'nullable|integer',
            'store_id' => 'nullable|integer',
        ]);
        $group = GroupMaster::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Group created successfully',
            'data'=> $group
        ], 201);
    }

    public function update(Request $request, $id){
        $group = GroupMaster::find($id);
        if(!$group){
            return response()->json(['success'=>false, 'message'=>'group not found'], 404);
        }
        $validated = $request->validate([
            'GroupID' => 'nullable|string|max:10',
            'Description' => 'nullable|string|max:30',
            'Selected' => 'nullable|string|max:1',
            'CreatedBy' => 'nullable|integer',
            'CreatedOn' => 'nullable|date',
            'LastChangedBy' => 'nullable|integer',
            'LastChangedOn' => 'nullable|date',
            'user_id' => 'nullable|integer',
            'third_party_id' => 'nullable|integer',
            'store_id' => 'nullable|integer',
        ]);
        $group->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Group updated successfully',
            'data'=> $group
        ]);
    }
    public function destroy($id){
        $group = GroupMaster::find($id);
        if(!$group){
            return response()->json(['success'=>false, 'message'=>'group not found'], 404);
        }
        $group->delete();

        return response()->json([
            'success' => true,
            'message' => 'group deleted successfully'
        ]);

    }

}
