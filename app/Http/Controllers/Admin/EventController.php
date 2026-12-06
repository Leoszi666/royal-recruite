<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return view('admin.events', [
            'events' => Event::query()
                ->with('chapter')
                ->orderBy('event_date')
                ->orderBy('id')
                ->get(),
            'chapters' => Chapter::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $event = Event::create($this->validated($request));

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Ride baru "'.$event->title.'" berhasil dipublikasikan.');
    }

    public function update(Request $request, Event $event)
    {
        $event->update($this->validated($request));

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Jadwal ride "'.$event->title.'" berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $title = $event->title;
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Jadwal "'.$title.'" telah dihapus.');
    }

    public function togglePublish(Event $event)
    {
        $event->update(['is_published' => ! $event->is_published]);

        return redirect()
            ->route('admin.events.index')
            ->with('status', $event->is_published
                ? 'Jadwal "'.$event->title.'" kini tayang di landing page.'
                : 'Jadwal "'.$event->title.'" disembunyikan dari landing page.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'chapter_id' => ['required', 'integer', 'exists:chapters,id'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'vol_number' => ['required', 'integer', 'min:1', 'max:99'],
            'event_date' => ['required', 'date'],
            'meeting_point' => ['required', 'string', 'max:200'],
            'location' => ['required', 'string', 'max:200'],
            'maps_url' => ['nullable', 'url', 'max:2000'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['maps_url'] = $data['maps_url'] ?? null;

        return $data;
    }
}
