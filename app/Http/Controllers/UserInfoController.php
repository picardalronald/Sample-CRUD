<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateInfoRequest;
use App\Http\Requests\UserInfoRequest;
use App\Models\Userinfo;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    public function overview(){
        $alluser = Userinfo::all();

        return view('overview', compact('alluser'));
    }

    public function addinfo() {
        return view('addinfo');
    }

    public function create(UserInfoRequest $request) {
        
       Userinfo::create($request->validated());
        
       return redirect()->route('overview')->with('success', 'User added successfully');
    }

    public function edit(string $id) {
        
       $user = Userinfo::findOrFail($id);

        return view('updateinfo', compact('user'));
    }

    public function update(UpdateInfoRequest $request, Userinfo $id) {
        
        $id->update($request->validated());

        return redirect()->route('overview')->with('success', 'User Updated Successfully');
    }

    public function delete(Userinfo $id) {

        $id->delete();

        return redirect()->back();
    }
}


