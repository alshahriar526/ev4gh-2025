<?php

namespace App\Http\Controllers;

use App\Models\NewYearCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NewYearCardController extends Controller
{
    private const ACTIONS = 'download,facebook,x,linkedin,share';

    /* ===================== public ===================== */

    /**
     * Save a finished card (PNG made in the browser) after the visitor ticked the consent box.
     * Only the finished card is uploaded, never the original photo.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'card' => 'required|file|mimes:png|max:6144|dimensions:width=1080,height=1350',
            'year' => 'required|integer|min:2020|max:2100',
            'design' => 'required|in:' . implode(',', NewYearCard::DESIGNS),
            'name' => 'required|string|max:40',
            'designation' => 'nullable|string|max:60',
            'greeting' => 'nullable|string|max:220',
            'action' => 'required|in:' . self::ACTIONS,
            'consent' => 'accepted',
        ]);

        $slug = Str::lower(Str::random(20));
        $dir = 'assets/images/new-year-cards/' . $data['year'] . '/';
        $file = $slug . '.png';

        try {
            $request->file('card')->move(public_path($dir), $file);
        } catch (\Throwable $e) {
            Log::error('New Year card could not be saved: ' . $e->getMessage());
            return response()->json(['message' => 'The card could not be saved. Please try again.'], 500);
        }

        $isDownload = $data['action'] === 'download';

        $card = NewYearCard::create([
            'slug' => $slug,
            'year' => $data['year'],
            'design' => $data['design'],
            'name' => trim($data['name']),
            'designation' => isset($data['designation']) ? trim($data['designation']) : null,
            'greeting' => isset($data['greeting']) ? trim($data['greeting']) : null,
            'image' => $dir . $file,
            'downloads' => $isDownload ? 1 : 0,
            'shares' => $isDownload ? 0 : 1,
            'ip_hash' => hash('sha256', $request->ip() . '|' . config('app.key')),
        ]);

        return response()->json([
            'slug' => $card->slug,
            'url' => route('new-year-card.show', $card),
            'image' => asset($card->image),
        ], 201);
    }

    /** Count another download / share of a card that is already saved. */
    public function track(Request $request, NewYearCard $card)
    {
        $action = $request->validate(['action' => 'required|in:' . self::ACTIONS])['action'];
        $card->increment($action === 'download' ? 'downloads' : 'shares');

        return response()->json(['ok' => true]);
    }

    /** Public share page: Facebook, LinkedIn and X read its Open Graph tags and show the card in the post. */
    public function show(NewYearCard $card)
    {
        abort_unless($card->is_public, 404);

        return view('front.page.new-year-card', compact('card'));
    }

    /* ===================== admin ===================== */

    public function adminIndex(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $cards = NewYearCard::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', '%' . $q . '%')
                        ->orWhere('designation', 'like', '%' . $q . '%')
                        ->orWhere('greeting', 'like', '%' . $q . '%');
                });
            })
            ->latest()
            ->paginate(24)
            ->withQueryString();

        $totals = [
            'cards' => NewYearCard::count(),
            'downloads' => (int) NewYearCard::sum('downloads'),
            'shares' => (int) NewYearCard::sum('shares'),
        ];

        // echo "dfadsfasdfas";
        return view('admin.new-year-cards.index', compact('cards', 'totals', 'q'));
    }

    public function toggle(NewYearCard $card)
    {
        $card->update(['is_public' => !$card->is_public]);

        return back()->with('success', $card->is_public ? 'Card is visible again.' : 'Card hidden. Its share link now shows "not found".');
    }

    public function destroy(NewYearCard $card)
    {
        $path = public_path($card->image);
        if ($card->image && is_file($path)) {
            @unlink($path);
        }
        $card->delete();

        return back()->with('success', 'Card deleted.');
    }
}
