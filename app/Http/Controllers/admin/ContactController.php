<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Contacts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contacts::query()
            ->where('reply_id', null)
            ->with('reply');

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int)$request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhere('message', 'like', "%{$s}%");
            });
        }

        $contacts = $query->orderByDesc('created_at')->paginate(50)->appends($request->query());
        return view('admin.contact.index', compact('contacts'));
    }

    public function reply(Request $request, string $id)
    {
        $request->validate([
            'message' => ['required', 'string'],
        ], [
            'message.required' => 'Nội dung trả lời không được để trống',
        ]);
        $reply_id = Contacts::find($id);
        if (!$reply_id) {
            return redirect()->route('admin.contact.index')->with('error', 'Liên hệ không tồn tại!');
        }

        $reply_id->status = 1;
        $reply_id->save();

        Contacts::create([
            'full_name' => Auth::user()->name ?? 'Hệ thống',
            'email'     => Auth::user()->email ?? 'admin@nioo.io.vn',
            'phone'     => Auth::user()->phone ?? '0123456789',
            'message'   => $request->message,
            'status'    => 1,
            'reply_id'  => $reply_id->id,
        ]);

        return redirect()->route('admin.contact.show', $reply_id->id)->with('success', 'Đã gửi trả lời!');
    }

    public function show(string $id)
    {
        $contact = Contacts::where('reply_id', null)
            ->with(['reply' => function ($qr) {
                $qr->select('id', 'full_name', 'email', 'phone', 'message', 'reply_id', 'created_at');
            }])
            ->select('id', 'full_name', 'email', 'phone', 'message', 'status', 'created_at')
            ->find($id);

        if (!$contact) {
            return redirect()->route('admin.contact.index')->with('error', 'Liên hệ không tồn tại!');
        }
        return view('admin.contact.show', compact('contact'));
    }

    public function delete(string $id)
    {
        $contact = Contacts::find($id);
        if (!$contact) {
            return redirect()->route('admin.contact.index')->with('error', 'Liên hệ không tồn tại!');
        }
        $contact->delete();
        return redirect()->route('admin.contact.index')->with('success', 'Đã chuyển liên hệ vào thùng rác!');
    }

    public function trash()
    {
        $contacts = Contacts::onlyTrashed()->orderByDesc('deleted_at')->paginate(30);
        return view('admin.contact.trash', compact('contacts'));
    }

    public function restore(string $id)
    {
        $contact = Contacts::onlyTrashed()->find($id);
        if (!$contact) {
            return redirect()->route('admin.contact.trash')->with('error', 'Không tìm thấy trong thùng rác!');
        }
        $contact->restore();
        return redirect()->route('admin.contact.trash')->with('success', 'Khôi phục liên hệ thành công!');
    }

    public function destroy(string $id)
    {
        $contact = Contacts::onlyTrashed()->find($id);
        if (!$contact) {
            return redirect()->route('admin.contact.trash')->with('error', 'Không tìm thấy trong thùng rác!');
        }
        $contact->forceDelete();
        return redirect()->route('admin.contact.trash')->with('success', 'Xoá vĩnh viễn liên hệ thành công!');
    }
}
