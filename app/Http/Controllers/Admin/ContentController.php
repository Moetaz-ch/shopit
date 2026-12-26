<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Page;
use App\Models\Slide;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** One small CRUD for brands, carousel slides and static pages. */
class ContentController extends Controller
{
    private const TYPES = [
        'brands' => [Brand::class, [
            'name' => 'required|string|max:120', 'image' => 'nullable|image|max:5120',
        ]],
        'slides' => [Slide::class, [
            'title_ar' => 'nullable|string|max:120', 'title_fr' => 'nullable|string|max:120', 'title_en' => 'nullable|string|max:120',
            'subtitle_ar' => 'nullable|string|max:200', 'subtitle_fr' => 'nullable|string|max:200', 'subtitle_en' => 'nullable|string|max:200',
            'link' => ['nullable', 'string', 'max:255', 'regex:#^(/|https?://)#'], 'image' => 'nullable|image|max:5120',
        ]],
        'pages' => [Page::class, [
            'title_ar' => 'required|string|max:150', 'title_fr' => 'required|string|max:150', 'title_en' => 'required|string|max:150',
            'body_ar' => 'nullable|string', 'body_fr' => 'nullable|string', 'body_en' => 'nullable|string',
        ]],
    ];

    public function index(Request $request, string $type)
    {
        [$model, $rules] = self::TYPES[$type];

        return view('admin.content', [
            'type' => $type,
            'fields' => array_keys($rules),
            'rows' => $model::orderBy('sort_order')->orderBy('id')->get(),
            'editing' => $request->filled('edit') ? $model::findOrFail($request->integer('edit')) : null,
        ]);
    }

    public function save(Request $request, ImageService $images, string $type, ?int $id = null)
    {
        [$model, $rules] = self::TYPES[$type];
        $data = $request->validate($rules + ['sort_order' => 'nullable|integer|min:0']);
        $row = $id ? $model::findOrFail($id) : new $model;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);

        if ($request->hasFile('image')) {
            $images->delete($row->image);
            $data['image'] = $images->store($request->file('image'), $type);
        }
        if (! $row->exists && $type !== 'slides') {
            $data['slug'] = (Str::slug($data['name'] ?? $data['title_fr']) ?: $type).'-'.Str::lower(Str::random(4));
        }
        $row->fill($data)->save();

        return redirect()->route('admin.content.index', $type)->with('success', __('ui.saved'));
    }

    public function destroy(ImageService $images, string $type, int $id)
    {
        $row = self::TYPES[$type][0]::findOrFail($id);
        $images->delete($row->image);
        $row->delete();

        return back()->with('success', __('ui.deleted'));
    }
}
