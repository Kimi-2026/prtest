<?php
namespace App\Controllers;
use App\Models\BookingController;

class Booking extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $username = session()->get('username');

        $data['bookings'] = $bookingModel->where('username', $username)
                                         ->orderBy('booking_date', 'DESC')
                                         ->findAll();
        return view('booking/index', $data);
    }

    public function store()
    {
        $bookingModel = new BookingModel();
        $bookingModel->save([
            'username' => session()->get('username'),
            'title' => $this->request->getPost('title'),
            'booking_date' => $this->request->getPost('booking_date'),
            'notes' => $this->request->getPost('notes'),
            'status' => 'Pending',
            'created_at' => date('Y-m-d H:i:s')

        ]);

        session()->setFlashdata('success', 'Tempahan anda berjaya dihantar.');
        return redirect()->to('/bookings');
    }
}
?>