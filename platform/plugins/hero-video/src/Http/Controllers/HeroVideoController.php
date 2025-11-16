<?php

namespace Botble\HeroVideo\Http\Controllers;

use Botble\Base\Facades\PageTitle;
use Botble\Base\Http\Controllers\BaseController;
use Botble\HeroVideo\Models\HeroVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroVideoController extends BaseController
{
    public function index()
    {
        PageTitle::setTitle('Hero Videos');
        
        $videos = HeroVideo::orderBy('order', 'asc')->get();
        
        return view('plugins/hero-video::admin.index', compact('videos'));
    }

    public function create()
    {
        PageTitle::setTitle('Create Hero Video');
        
        return view('plugins/hero-video::admin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:500',
            'button_target' => 'nullable|string|in:_self,_blank',
            'video_type' => 'required|in:upload,youtube,vimeo',
            'video_url' => 'nullable|string',
            'video_file' => 'nullable|string',
            'thumbnail_image' => 'nullable|string',
            'overlay_opacity' => 'nullable|integer|min:0|max:100',
            'text_color' => 'nullable|string|max:20',
            'status' => 'required|in:published,draft',
            'order' => 'nullable|integer',
        ]);

        HeroVideo::create($validated);

        return redirect()
            ->route('hero-videos.index')
            ->with('success', 'Hero video created successfully!');
    }

    public function edit($id)
    {
        $video = HeroVideo::findOrFail($id);
        PageTitle::setTitle('Edit Hero Video: ' . $video->name);
        
        return view('plugins/hero-video::admin.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = HeroVideo::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:500',
            'button_target' => 'nullable|string|in:_self,_blank',
            'video_type' => 'required|in:upload,youtube,vimeo',
            'video_url' => 'nullable|string',
            'video_file' => 'nullable|string',
            'thumbnail_image' => 'nullable|string',
            'overlay_opacity' => 'nullable|integer|min:0|max:100',
            'text_color' => 'nullable|string|max:20',
            'status' => 'required|in:published,draft',
            'order' => 'nullable|integer',
        ]);

        $video->update($validated);

        return redirect()
            ->route('hero-videos.index')
            ->with('success', 'Hero video updated successfully!');
    }

    public function destroy($id)
    {
        $video = HeroVideo::findOrFail($id);
        $video->delete();

        return redirect()
            ->route('hero-videos.index')
            ->with('success', 'Hero video deleted successfully!');
    }
}
