<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Tampilkan semua data (index).
     */
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    /**
     * Form tambah data.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Simpan data baru.
     */
    public function store(Request $request)
   {
    try {
       $validatedData= $request->validate([
            'title' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'nilai' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);



        // $path = null;
        // if ($request->hasFile('photo')) {
        //     // Simpan ke storage/app/public/photos
        //     $path = $request->file('photo')->store('photos', 'public');
        // }

        $image = $request->file('image');
        $imageName = $image->hashName();
        $imagePath = $image->storeAs('public', $imageName , 'image');
        

        Post::create([
            'title' => $request->input('title'),
            'kelas' => $request->input('kelas'),
            'nilai' => $request->input('nilai'),
            'image' => $imageName,
        ]);

        return redirect()->route('posts.index')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An Error occured: '. $e->getMessage()]);
        }
    }
    /**
     * Show detail per id.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Form edit data.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update data.
     */
    public function update(Request $request, Post $post)

    {
    try{
      $validatedData = $request->validate([
            'title'  => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'nilai' => 'required|integer',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $data = $request->only(['title', 'kelas', 'nilai']);

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete('image/' . $imagePath);
            }
            $image = $request->file('image');
            $imageName = $image->hashName();
            $imagePath = $image->storeAs('public', $imageName , 'image');
        }

         $post->update([
            'title' => $validatedData['title'],
            'kelas' => $validatedData['kelas'],
            'nilai' => $validatedData['nilai'],
            'image' => $imagePath,
        ]);

        
        return redirect()->route('posts.index')
                         ->with('success', 'Post updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An Error occured: '. $e->getMessage()]);
        }
    }

    /**
     * Hapus data.
     */
    public function destroy(Post $post)
{
try{
      if ($post->image){
        Storage::disk('public')->delete('image/' . $post->image);
      }

      $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', 'Post deleted successfully.');
    }catch (\Exception $e) {
            return back()->withErrors(['error' => 'An Error occured: '. $e->getMessage()]);
        }
    }
}