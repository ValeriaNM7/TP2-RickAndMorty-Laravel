<?php

namespace App\Http\Controllers;

use App\Models\UserList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserListController extends Controller
{
    public function index()
    {
        $lists = UserList::where('user_id', Auth::id())->get();

        return view('Lists.index', compact('lists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:characters,episodes'
        ]);

        UserList::create([
            'name' => $request->name,
            'type' => $request->type,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('lists.index');
    }

    public function show($id)
    {
    $list = UserList::where('user_id', Auth::id())
        ->findOrFail($id);

    return view('Lists.show', compact('list'));
    }

public function update(Request $request, $id)
    {
    $list = UserList::where('user_id', Auth::id())
        ->findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:100'
    ]);

    $list->update([
        'name' => $request->name
    ]);

    return redirect()->route('lists.show', $id);
    }

public function destroy($id)
    {
    $list = UserList::where('user_id', Auth::id())
        ->findOrFail($id);

    $list->delete();

    return redirect()->route('lists.index');
    }
    public function addItem(Request $request, $id)
    {
    $list = UserList::where('user_id', Auth::id())
        ->findOrFail($id);

    if ($list->type == 'characters') {
        $request->validate([
            'item_id' => 'required|integer|exists:characters,id'
        ]);

        $list->characters()->syncWithoutDetaching([
            $request->item_id
        ]);
    } else {
        $request->validate([
            'item_id' => 'required|integer|exists:episodes,id'
        ]);

        $list->episodes()->syncWithoutDetaching([
            $request->item_id
        ]);
    }

    return redirect()->route('lists.show', $id);
    }
    public function removeItem($id, $itemId)
    {
    $list = UserList::where('user_id', Auth::id())
        ->findOrFail($id);

    if ($list->type == 'characters') {
        $list->characters()->detach($itemId);
    } else {
        $list->episodes()->detach($itemId);
    }

    return redirect()->route('lists.show', $id);
    }
}