<?php
namespace App\Http\Controllers\API;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UploadController extends Controller
{
    // Upload profile picture and store Firebase Storage URL
    public function uploadProfilePicture(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|image|max:5120', // 5 MB
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }
        $user = $request->user();
        $file = $request->file('file');
        $path = "profile_pictures/{$user->id}/" . uniqid() . '.' . $file->getClientOriginalExtension();
        // Assume a Firebase storage service is bound as 'firebase.storage'
        $url = app('firebase.storage')->upload($file->getPathname(), $path);
        $user->profile_picture_url = $url;
        $user->save();
        return response()->json(['status' => 'success', 'message' => 'Profile picture uploaded', 'data' => ['url' => $url]]);
    }

    // Upload before/after condition images for an order
    public function uploadConditionImages(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'before' => 'nullable|image|max:5120',
            'after'  => 'nullable|image|max:5120',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }
        $order = Order::findOrFail($orderId);
        $uploaded = [];
        foreach (['before', 'after'] as $type) {
            if ($request->hasFile($type)) {
                $file = $request->file($type);
                $path = "order_images/{$orderId}/{$type}/" . uniqid() . '.' . $file->getClientOriginalExtension();
                $url = app('firebase.storage')->upload($file->getPathname(), $path);
                OrderImage::create([
                    'order_id' => $orderId,
                    'image_type' => $type,
                    'url' => $url,
                ]);
                $uploaded[$type] = $url;
            }
        }
        return response()->json(['status' => 'success', 'message' => 'Condition images uploaded', 'data' => $uploaded]);
    }

    // Upload payment proof for transfer payments
    public function uploadPaymentProof(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|image|max:5120', // 5 MB
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }
        $order = Order::findOrFail($orderId);
        $file = $request->file('file');
        $path = "payment_proofs/{$orderId}/" . uniqid() . '.' . $file->getClientOriginalExtension();
        $url = app('firebase.storage')->upload($file->getPathname(), $path);
        $order->payment_proof_url = $url;
        $order->save();
        return response()->json(['status' => 'success', 'message' => 'Payment proof uploaded', 'data' => ['url' => $url]]);
    }
}
?>
