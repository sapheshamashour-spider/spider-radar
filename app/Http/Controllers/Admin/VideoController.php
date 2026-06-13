<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
class VideoController  extends Controller
{
     public function edit()
    {
        $video = Video::first(); // فيديو واحد بس
        return view('admin.video.index', compact('video'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'video_url' => ['nullable', 'url'],
            'title' => ['nullable', 'string']
        ]);

        $video = Video::first();

        if (!$video) {
            $video = new Video();
        }

        $video->video_url = $request->video_url;
        $video->title = $request->title;
        $video->save();

        return back()->with('success', 'Video updated');
    }
}
