<?php

namespace App\Http\Controllers;
use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    protected $userService;
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function index() {
        $users = $this->userService->getUserList(10);
        return view('user.index', compact('users'));
    }
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $this->userService->handleStoreUser($data);
        return response()->json(['success' => __('user_created')]);
    }
    public function edit($id) {
        $user = $this->userService->getUserById($id);
        return view('user.edit', compact('user'));
    }
    public function update(StoreUserRequest $request, $id)
    {
        $data = $request->validated();
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $this->userService->handleUpdateUser($id, $data);
        return response()->json(['success' => __('user_updated')]);
    }
    public function destroy($id) {
        $user = $this->userService->getUserById($id);
        if ($user->email === 'kheavanna@gmail.com') {
            return redirect()->route('users.index')->with('error', __('cannot_delete_admin'));
        }
        $this->userService->handleDeleteUser($id);
        return redirect()->route('users.index')->with('success', __('user_deleted'));
    }
}
