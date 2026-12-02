<?php
namespace App\Controllers;

class Booking extends BaseController
{
    public function index(){
        if(! session()->get('isLoggedIn')){
            return redirect()->to(site_url('auth/login'));
        }

        $data = [
            'username' => session() -> get('username'),
            'bookings' => session() -> get('bookings') ?? [],
        ];
        return view('booking/index', $data);
    }

    public function store(){
        if(! session()->get('isLoggedIn')){
            return redirect() ->to(site_url('auth/login'));
        }

        $bookings = session()->get('bookings') ?? [];

        $bookings[] = [
            'title' => $this->request->getPost('title'),
            'date' => $this->request->getPost('date'),
            'notes' => $this->request->getPost('notes'),
            'by' => session()->get('username'),
            
        ];

        session()->set('bookings', $bookings);
        return redirect()->to(site_url('bookings'))->with('success', 'Booking Successfully Created');
    }

    
}
?>