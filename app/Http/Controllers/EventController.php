<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventTransaction;
use Dotenv\Util\Str;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;

class EventController extends Controller
{
    public function index()
    {
        try {
            $data = Event::all();
            return response()->json(array('data' => $data, 'success' => true), 200);
        } catch (\Exception $e) {
            return response()->json(array('data' => null, 'success' => false, 'message' => $e->getMessage()), 200);
        }
    }

    public function show(Request $request, String $id)
    {
        if (!$id) {
            return response()->json(array('data' => null, 'success' => false), 200);
        }
        try {

            $data = Event::where('slug', $id)->with('event_type')->first();
            return response()->json(array('data' => $data, 'success' => true), 200);
        } catch (\Exception $e) {
            return response()->json(array('data' => null, 'success' => false, 'message' => $e->getMessage()), 200);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'event_name' => 'required',
                'event_type' => 'required',
                'username' => 'required',
                'phone_number' => 'required',
                'event_date' => 'required',
                'event_time' => 'required',
                'event_location' => 'required',
                'event_price' => 'required'

            ], [
                'event_name.required' => 'Nama acara harus diisi.',
                'event_type.required' => 'Jenis acara harus diisi.',
                'username.required' => 'Nama pemesan harus diisi.',
                'phone_number.required' => 'Nomor telepon harus diisi.',
                'event_date.required' => 'Tanggal acara harus diisi.',
                'event_time.required' => 'Waktu acara harus diisi.',
                'event_location.required' => 'Lokasi acara harus diisi.',
                'event_price.required' => 'Harga acara harus diisi.',
            ], [
                'event_name' => 'Nama Acara',
                'event_type' => 'Jenis Acara',
                'username' => 'Nama Pemesan',
                'phone_number' => 'Nomor Telepon',
                'event_date' => 'Tanggal Acara',
                'event_time' => 'Waktu Acara',
                'event_location' => 'Lokasi Acara',
                'event_price' => 'Harga Acara',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak valid.',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $eventID = Event::where('title', $request->event_name)->first();
            var_dump($eventID->id);exit;
            if (!$eventID) {
                $event = EventTransaction::create([
                    'event_id' => $eventID->id,
                    'event_name' => $request->event_name,
                    'event_type_id' => $request->event_type_id,
                    'event_type' => $request->event_type,
                    'member_id' => $request->member_id,
                    'username' => $request->username,
                    'phone_number' => $request->phone_number,
                    'event_date' => $request->event_date,
                    'event_time' => $request->event_time,
                    'event_location' => $request->event_location,
                    'event_price' => $request->event_price,
                    'slug' => Uuid::uuid4()->toString(),
                    'event_status_id' => 1,
                    'created_at' => now()
                ]);
            } else {
                $event = EventTransaction::updateOrCreate(
                    ['event_name' => $request->event_name, 'member_id' => $request->member_id],
                    [
                        'event_id' => $eventID->id,
                        'event_type_id' => $request->event_type_id,
                        'event_type' => $request->event_type,
                        'member_id' => $request->member_id,
                        'username' => $request->username,
                        'phone_number' => $request->phone_number,
                        'event_date' => $request->event_date,
                        'event_time' => $request->event_time,
                        'event_location' => $request->event_location,
                        'event_price' => $request->event_price,
                        'event_status_id' => 1,
                        'slug' => Uuid::uuid4()->toString()
                    ]
                );
            }
            return response()->json(array('data' => $event, 'success' => true), 200);
        } catch (\Exception $e) {
            return response()->json(array('data' => null, 'success' => false, 'message' => $e->getMessage()), 200);
        }
    }


    public function showEventTransactionByUserId(String $id, String $slug)
    {
        try {
            $isRegistered = false;
            $memberId = Member::where('slug', $id)->first();
            $eventId = Event::where('slug', $slug)->first();
            $data = EventTransaction::where('member_id', $memberId->id)->where('event_name', $eventId->title)->with('event_type', 'member', 'event')->get();
            if (count($data) > 0) {
                $isRegistered = true;
            }
            return response()->json(array('data' => $data, 'success' => true, 'isRegistered' => $isRegistered), 200);
        } catch (\Exception $e) {
            return response()->json(array('data' => null, 'success' => false, 'message' => $e->getMessage(), 'isRegistered' => false), 200);
        }
    }

    public function showTransactionByUserId(Request $request, String $slug)
    {
        $page = $request->input('page') ? $request->input('page') : 1;
        $limit = $request->input('limit') ? $request->input('limit') : 10;

        try {
            $isRegistered = false;
            $memberId = Member::where('slug', $slug)->first();
            $data = EventTransaction::where('member_id', $memberId->id)->with('event_type', 'event_status', 'event')->paginate($limit);
            if (count($data) > 0) {
                $isRegistered = true;
            }
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json(array('data' => null, 'success' => false, 'message' => $e->getMessage(), 'isRegistered' => false), 200);
        }
    }
}
