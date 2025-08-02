<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Support;
use Illuminate\Http\Request;

class SupportUserController extends Controller
{
    //ENTER (done)
    public function index() 
    {
        $supports = Support::paginate(10);
        return view('backend.supports-users.index', compact('supports'));
    }

    // CREATE (done)
    public function create() 
    {
        return view('backend.supports-users.create');
    }


    // EDIT (done)
    public function edit(Support $support)
    {
        return view('backend.supports-users.edit', compact('support'));
    }


    // STORE DATA (done)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'=> 'required|string|max:260',
            'last_name'=> 'required|string|max:260',
            'email'=> 'required|email|unique:supports,email',
            'comments'=> 'required|string',
        ], [
            'first_name'=> 'Plase add your First Name',
            'last_name'=> 'Plase add your Last Name',
            'email'=> 'Please add your Email',
            'comments'=> 'Please add your Comments',
        ]);

        $support = Support::create($validated);

        if ($support) {
            return redirect()->route('backend.supports-users.index')->with('success','Data has been ADDED.');
        }

        return redirect()->back()->with('error','FAILED to add data.');
    }


    // UPDATE (done)
    public function update(Request $request, Support $support)
    {
        $validated = $request->validate([
            'first_name'=> 'required|string|max:260',
            'last_name'=> 'required|string|max:260',
            'email'=> 'required|email',
            'comments'=>'required|string'
        ], [
            'first_name'=> 'Your First Name is required.',
            'last_name'=> 'Your Last name is required.',
            'email'=> 'This Email already taken.',
            'comments'=> 'Comments field is required.',
        ]);
        
        $support->update($validated);
        
        return redirect()->route('backend.supports-users.index')->with('success','Data UPDATED successfully.');
    }

    // DESTROY (done)
    public function destroy(Support $support)
    {
        if ($support->delete()) {
            return redirect()->route('backend.supports-users.index')->with('success','Data has been DELETED.');
        }

        return redirect()->back()->with('error','FAILED to delete data.');
    }

}
