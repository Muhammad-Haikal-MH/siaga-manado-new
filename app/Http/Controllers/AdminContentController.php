<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminContentController extends Controller
{
    public function newsIndex(Request $request) { return $this->index($request, 'news'); }
    public function mitigationIndex(Request $request) { return $this->index($request, 'mitigation'); }
    public function newsCreate() { return $this->form('news'); }
    public function mitigationCreate() { return $this->form('mitigation'); }
    public function newsEdit(int $id) { return $this->form('news', $id); }
    public function mitigationEdit(int $id) { return $this->form('mitigation', $id); }
    public function newsStore(Request $request) { return $this->save($request, 'news'); }
    public function mitigationStore(Request $request) { return $this->save($request, 'mitigation'); }
    public function newsUpdate(Request $request, int $id) { return $this->save($request, 'news', $id); }
    public function mitigationUpdate(Request $request, int $id) { return $this->save($request, 'mitigation', $id); }
    public function newsPublish(int $id) { return $this->publish('news', $id); }
    public function mitigationPublish(int $id) { return $this->publish('mitigation', $id); }
    public function newsDelete(int $id) { return $this->delete('news', $id); }
    public function mitigationDelete(int $id) { return $this->delete('mitigation', $id); }

    private function index(Request $request, string $type)
    {
        $query = ContentItem::where('type', $type);
        if ($request->filled('q')) $query->where('title', 'like', '%' . $request->query('q') . '%');
        if ($request->query('status') === 'draft' || $request->routeIs('admin.berita.draft')) $query->where('status', 'draft');
        $items = $query->latest()->get();
        $profile = app(\App\Services\AdminMockService::class)->getAdminProfile();
        return view('admin.content.index', compact('items', 'type', 'profile') + [
            'activeNav' => $type === 'news' ? 'berita' : 'mitigasi',
        ]);
    }

    private function form(string $type, ?int $id = null)
    {
        $item = $id ? ContentItem::where('type', $type)->findOrFail($id) : null;
        $profile = app(\App\Services\AdminMockService::class)->getAdminProfile();
        return view('admin.content.form', compact('item', 'type', 'profile') + [
            'activeNav' => $type === 'news' ? 'berita' : 'mitigasi',
        ]);
    }

    private function save(Request $request, string $type, ?int $id = null)
    {
        $item = $id ? ContentItem::where('type', $type)->findOrFail($id) : new ContentItem();
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:200'],
            'category' => ['nullable', 'string', 'max:100'],
            'summary' => ['required', 'string', 'min:10', 'max:1000'],
            'body' => ['required', 'string', 'min:20', 'max:30000'],
            'image_url' => ['nullable', 'url:http,https', 'max:2000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);
        $item->fill($data);
        $item->type = $type;
        if ($item->exists) $item->payload = null;
        if (!$item->exists) $item->slug = Str::slug($data['title']) . '-' . Str::lower(Str::random(6));
        if ($data['status'] === 'published' && !$item->published_at) $item->published_at = now();
        if ($data['status'] === 'draft') $item->published_at = null;
        $item->save();
        return redirect()->route($type === 'news' ? 'admin.berita.index' : 'admin.mitigasi.index')->with('success', 'Konten berhasil disimpan.');
    }

    private function publish(string $type, int $id)
    {
        $item = ContentItem::where('type', $type)->findOrFail($id);
        $item->update(['status' => 'published', 'published_at' => now()]);
        return back()->with('success', 'Konten berhasil dipublikasikan.');
    }

    private function delete(string $type, int $id)
    {
        ContentItem::where('type', $type)->findOrFail($id)->delete();
        return back()->with('success', 'Konten berhasil dihapus.');
    }
}
