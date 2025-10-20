<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreBlogRequest;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function __construct() {

    $this->middleware('auth')->only('create','my_Blogs','edit','update','destory');        
    }
   

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories= Category::get();
        return view('theme.blogs.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogRequest $request)
    {
        $vaildated_data= $request->validated();
        $image= $request->image;
        $newImageName=time().'-'.$image->getClientOriginalName();
        $image->storeAs('blogs',$newImageName,'public');
        $vaildated_data['image']=$newImageName;

        $vaildated_data['user_id']= Auth::user()->id;

        Blog::create($vaildated_data);

        return back()->with('BlogCreateResponse','تم إضافة المقالة بنجاح');

    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        


                return view('theme.single-blog',compact('blog'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        if($blog->user_id==Auth::user()->id) {

         $categories= Category::get();
        return view('theme.blogs.edit',compact('categories','blog'));
        }

        abort(403);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBlogRequest $request, Blog $blog)
    {
                if($blog->user_id==Auth::user()->id) {

         $vaildated_data= $request->validated();
         if($request->hasFile('image')) {

              Storage::delete('public/blogs/$blog->image');
        $image= $request->image;
        $newImageName=time().'-'.$image->getClientOriginalName();
        $image->storeAs('blogs',$newImageName,'public');
        $vaildated_data['image']=$newImageName;
         }


$blog->update($vaildated_data);
        return back()->with('BlogUpdateResponse','تم تعديل المقالة بنجاح');
                }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
                if($blog->user_id==Auth::user()->id) {

              Storage::delete('public/blogs/$blog->image');
                        $blog->delete();
                         return back()->with('BlogDeleteResponse','تم حذف المقالة بنجاح');



                }

    }
    public function my_Blogs()
    {
        
        $blogs= Blog::where('user_id',Auth::user()->id)->paginate(10);

        return view('theme.blogs.my-Blogs',compact('blogs'));
    }
}
