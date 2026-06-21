<?php

namespace App\Http\Controllers;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /* プロフィール画面表示 */
    public function show(Request $request)
    {
        $user = $request->user();
        $page = $request->query('page',);
        $sellItems = $user->items()->latest()->get();
        $buyItems = $user->purchases()->with('item')->latest()->get()->pluck('item')->filter();
        return view('mypage.show', compact('user', 'sellItemes', 'buyItems', 'page'));
    } 
     /* プロフィール編集画面表示 */
    public function edit(Request $request)
    {
        $user = $request->user();
        $profile = $user->profile;
        $address =$user->address;
        return view('mypageprofile.edit', compact('user', 'profile', 'address'));
    } 
    /* プロフィール更新処理 */
    public function update(ProfileUpdateRequest $request)
    {
            $user = $request->user();
            DB::beginTransaction();
            try {
            // usersテーブルの更新
                $user->update([
                    'name' => $request->input('name'),
                ]);
                // profiles テーブル更新 or 作成
            $profile = $user->profile()->firstOrCreate([]);
            if ($request->hasFile('avatar')) {
            // 古い画像があれば削除
                if (!empty($profile->avatar_path) && Storage::disk('public')->exists($profile->avatar_path)) {
                Storage::disk('public')->delete($profile->avatar_path);
            }
            $profile->bio = $request->input('bio');
            $profile->save();
        }
            // addresses テーブル更新 or 作成
            $user->address()->updateOrCreate([], [
                    'postal_code' => preg_replace('/-/', '', $request->input('postal_code')),
                    'perfecture' => $request->input('perfecture'),
                    'city' => $request->input('city'),
                    'line1' => $request->input('line1'),
                    'line2' => $request->input('line2'),
                    'phone' => $request->input('phone'),
                ]);
            DB::commit();
            return redirect()->route('mypage.show')->with('success', 'プロフィールを更新しました。');
        }
          catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'プロフィールの更新に失敗しました。');
        }
    }   

}