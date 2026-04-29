<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminProfileController extends Controller
{


    public function index()
    {
        $profile = User::where('id', Auth::user()->id)->first();
        return view('admin.profile.index', compact('profile'));
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);

        $user = User::find(Auth::user()->id);

        if ($request->hasFile('image')) {
            $this->updateUserImage($request, $user);
        }
    
        $this->updateUserData($request, $user);    
        toastr('تم التعديل بنجاح!', 'success');
    
        return redirect()->back();
    }
    
    private function validateRequest(Request $request)
    {
        $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'email' => ['required', 'email', 'max:200'],
            'password' => ['sometimes'],
        ]);
    }
    
    private function updateUserImage(Request $request, User $user)
    {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads'), $imageName);
        $path = 'uploads/' . $imageName;
    
        $user->update(['image' => $path]);
    }
    
    private function updateUserData(Request $request, User $user)
    {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->filled('password') ? bcrypt($request->password) : $user->password,
        ]);
    }
    
}
