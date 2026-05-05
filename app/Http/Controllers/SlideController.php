<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;
use Illuminate\Support\Facades\File;

class SlideController extends Controller
{
    public function getList()
    {
        $slides = Slide::paginate(10);
        return view('admin.slide.list', compact('slides'));
    }

    public function getAdd()
    {
        return view('admin.slide.add');
    }

    public function postAdd(Request $req)
    {
        $req->validate([
            'image' => 'required|image',
        ]);

        $slide = new Slide();
        $slide->link = $req->link ? $req->link : '';

        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image/slide'), $filename);
            $slide->image = $filename;
        }

        $slide->save();
        return redirect()->route('admin.slide.list')->with('success', 'Thêm Slide thành công');
    }

    public function getEdit($id)
    {
        $slide = Slide::findOrFail($id);
        return view('admin.slide.edit', compact('slide'));
    }

    public function postEdit(Request $req, $id)
    {
        $slide = Slide::findOrFail($id);
        $slide->link = $req->link ? $req->link : '';

        if ($req->hasFile('image')) {
            // Delete old image
            $oldPath = public_path('image/slide/' . $slide->image);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $file = $req->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image/slide'), $filename);
            $slide->image = $filename;
        }

        $slide->save();
        return redirect()->route('admin.slide.list')->with('success', 'Cập nhật Slide thành công');
    }

    public function getDelete($id)
    {
        $slide = Slide::findOrFail($id);
        $oldPath = public_path('image/slide/' . $slide->image);
        if (File::exists($oldPath)) {
            File::delete($oldPath);
        }
        $slide->delete();
        return redirect()->back()->with('success', 'Xóa Slide thành công');
    }
}
