<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


   public function store(Request $request)
{
    if (Auth::guard('student')->user()->email !== 'admin@gmail.com') {
        return redirect()->route('login')->with('error', 'Admin access required.');
    }

    try {
        $request->validate([
            'Course_Title'             => 'nullable|string|max:255',
            'Category'                 => 'nullable|string|max:255',
            'Level'                    => 'nullable|string|max:255',
            'Price'                    => 'nullable|numeric|min:0',
            'Original Price'           => 'nullable|numeric|min:0',
            'Short Description'        => 'nullable|string',
            'What Students Will Learn' => 'nullable|string',
            'Course Thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'Language'                 => 'nullable|in:English,Arabic,French',
            'Certificate'              => 'nullable|in:Yes,No',
            'Visibility'               => 'nullable|in:Public,Private,Unlisted',
            'STATUS'                   => 'nullable|in:Draft,Published,Scheduled',
            'Duration'                 => 'nullable|string|max:50',
            'Instructor Name'          => 'nullable|string|max:255',
        ]);

        // ── Thumbnail ──────────────────────────────────────────────
        $thumbnailPath = null;
        if ($request->hasFile('Course Thumbnail')) {
            $thumbnailPath = $request->file('Course Thumbnail')
                ->store('thumbnails', 'public');          // storage/app/public/thumbnails/
        }

        // ── Create course ──────────────────────────────────────────
        $course = Course::create([
            'Course_Title'             => $request->input('Course_Title'),
            'Category'                 => $request->input('Category'),
            'Level'                    => $request->input('Level'),
            'Price'                    => $request->input('Price'),
            'Original_Price'           => $request->input('Original Price', 0),

            // FIX: use the exact name sent by the form (with spaces)
            'Short_Description'        => $request->input('Short Description'),
            'What_Students_Will_Learn' => $request->input('What Students Will Learn'),

            'Course_Thumbnail'         => $thumbnailPath,   // e.g. "thumbnails/abc123.jpg"
            'Language'                 => $request->input('Language', 'English'),
            'Certificate'              => $request->input('Certificate', 'No'),
            'Visibility'               => $request->input('Visibility', 'Public'),
            'STATUS'                   => $request->input('STATUS', 'Draft'),
            'Duration'                 => $request->input('Duration'),

            // FIX: form sends "Instructor Name" not "Instructor_Name"
            'Instructor_Name'          => $request->input('Instructor Name'),
        ]);

        // ── Lessons + Videos ───────────────────────────────────────
        // The HTML form doesn't currently give lessons proper array names.
        // Add name attributes in the blade like:
        //   <input name="lessons[0][title]">
        //   <input type="file" name="lessons[0][video]">
        //
        // Then handle them here:
        if ($request->has('lessons')) {
            foreach ($request->input('lessons', []) as $index => $lessonData) {
                $videoPath = null;

                // Check if a video file was uploaded for this lesson index
                if ($request->hasFile("lessons.{$index}.video")) {
                    $videoPath = $request->file("lessons.{$index}.video")
                        ->store('videos', 'public');      // storage/app/public/videos/
                }

                // Save each lesson — adjust to your Lesson model/table
                $course->lessons()->create([
                    'title'      => $lessonData['title']    ?? "Lesson " . ($index + 1),
                    'duration'   => $lessonData['duration'] ?? null,
                    'access'     => $lessonData['access']   ?? 'Free',
                    'video_path' => $videoPath,             // e.g. "videos/xyz.mp4"
                    'order'      => $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Course created successfully!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        return redirect()->back()
                         ->with('error', 'An error occurred: ' . $e->getMessage())
                         ->withInput();
    }
}



    public function show($page = null)
    {
        if ($page == "managecourse") {
            $courses = Course::get();
            return view('admin.managecourse', compact('courses'));
        }
        elseif ($page == "payment") {
            $courses = Course::get();
            return view('payment', compact('courses'));
        }
        
        // Default behavior if no page specified
        $courses = Course::get();
        return view('admin.managecourse', compact('courses'));
    }

    public function details($course = null)
    {
        if ($course === null) {
            return view('coursedetails', ['course' => null]);
        }

        $course = Course::with('lessons')->findOrFail($course);

        return view('coursedetails', compact('course'));
    }

    public function getCoursesForDashboard()
    {
        $courses = Course::latest()->get();
        return $courses;
    }


    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
