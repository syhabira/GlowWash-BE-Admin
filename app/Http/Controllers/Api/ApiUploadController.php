<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionImage;
use Illuminate\Support\Facades\Storage;

class ApiUploadController extends Controller
{
    public function uploadProfile(Request $request)
    {
        $request->validate([
            'picture' => 'required|image|max:5120',
        ]);

        $user = $request->user();
        if ($request->hasFile('picture')) {
            $path = $request->file('picture')->store('profiles', 'public');
            $url = url('storage/' . $path);
            
            $user->update(['profile_picture_url' => $url]);
            
            return response()->json([
                'status' => 'success',
                'url' => $url,
            ]);
        }
        
        return response()->json(['status' => 'error', 'message' => 'No file uploaded'], 400);
    }

    public function uploadCondition(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        
        $request->validate([
            'before' => 'nullable|image|max:5120',
            'after' => 'nullable|image|max:5120',
        ]);

        $urls = [];

        if ($request->hasFile('before')) {
            $path = $request->file('before')->store('conditions', 'public');
            $url = url('storage/' . $path);
            $urls['before'] = $url;
            
            $transaction->images()->create([
                'image_type' => 'before',
                'url' => $url,
            ]);
        }

        if ($request->hasFile('after')) {
            $path = $request->file('after')->store('conditions', 'public');
            $url = url('storage/' . $path);
            $urls['after'] = $url;
            
            $transaction->images()->create([
                'image_type' => 'after',
                'url' => $url,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'urls' => $urls,
        ]);
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        
        $request->validate([
            'proof' => 'required|image|max:5120',
        ]);

        if ($request->hasFile('proof')) {
            if ($transaction->payment_proof) {
                Storage::disk('public')->delete($transaction->payment_proof);
            }
            
            $path = $request->file('proof')->store('proofs', 'public');
            $url = url('storage/' . $path);
            
            $transaction->update([
                'payment_proof' => $path,
                'payment_proof_url' => $url,
            ]);
            
            return response()->json([
                'status' => 'success',
                'url' => $url,
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'No file uploaded'], 400);
    }
}
