<?php

namespace App\Http\Controllers;

use App\Http\Requests\FreelancerRegisterRequest;
use App\Models\Freelancer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FreelancerController extends Controller
{
    public function register(FreelancerRegisterRequest $request)
    {
        // create user as freelancer with status pending
        $email = $request->input('email') ?? Str::lower(Str::replace(' ', '', $request->input('name'))).'@noemail.local';
        $user = User::create([
            'name' => $request->name,
            'email' => $email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'freelancer',
            'status' => 'pending'
        ]);

        $data = $request->only(['service_type','years_of_experience','about_you']);

        // handle files
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('freelancers/profile_photos','public');
        }
        if ($request->hasFile('id_card')) {
            $data['id_card'] = $request->file('id_card')->store('freelancers/id_cards','public');
        }
        if ($request->hasFile('professional_license')) {
            $data['professional_license'] = $request->file('professional_license')->store('freelancers/licenses','public');
        }

        $data['user_id'] = $user->id;
        $freelancer = Freelancer::create($data);

        return response()->json([
            'message' => 'Freelancer submitted for review',
            'freelancer' => $freelancer,
            'user' => $user
        ], 201);
    }
}
