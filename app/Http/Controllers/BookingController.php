<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\BoardingHouseRepositoryInterface;
use App\Interfaces\TransactionRepositoryInterface;
use App\Http\Requests\CustomerInformationStoreRequest;
use App\Models\Transaction;

class BookingController extends Controller
{
    private BoardingHouseRepositoryInterface $boardingHouseRepository;
    private TransactionRepositoryInterface $transactionRepository;

    public function __construct(
        BoardingHouseRepositoryInterface $boardingHouseRepository, 
        TransactionRepositoryInterface $transactionRepository)
    {
        $this->boardingHouseRepository = $boardingHouseRepository;
        $this->transactionRepository = $transactionRepository;
    }

    public function booking(Request $request, $slug)
    {
        $this->transactionRepository->saveTransactionDataToSession($request->all());

        return redirect()->route('booking.information', $slug);
    }

    public function information($slug)
    {
        $boardingHouse = $this->boardingHouseRepository->getBoardingHouseBySlug($slug);
        $transaction = $this->transactionRepository->getTransactionDataFromSession();
        $room = $this->boardingHouseRepository->getBoardingHouseRoomById($transaction['room_id']);

        return view('pages.booking.information', compact('boardingHouse', 'transaction', 'room'));

    }

    public function saveInformation(CustomerInformationStoreRequest $request, $slug)
    {
        $data = $request->validated();

        $this->transactionRepository->saveTransactionDataToSession($data);

        return redirect()->route('booking.checkout', $slug);
    }

    public function checkout($slug)
    {
        $boardingHouse = $this->boardingHouseRepository->getBoardingHouseBySlug($slug);
        $transaction = $this->transactionRepository->getTransactionDataFromSession();
        $room = $this->boardingHouseRepository->getBoardingHouseRoomById($transaction['room_id']);

        return view('pages.booking.checkout', compact('boardingHouse', 'transaction', 'room'));
    }

    public function payment(Request $request)
{
    $this->transactionRepository->saveTransactionDataToSession($request->all());

    $transaction = $this->transactionRepository->saveTransaction($this->transactionRepository->getTransactionDataFromSession());

    // Konfigurasi Midtrans
    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = config('midtrans.is_production');
    \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
    \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

    $params = array(
        'transaction_details' => array(
            'order_id' => $transaction->code,
            // PERBAIKAN DI SINI: Paksa menjadi integer agar tidak ada desimal/koma
            'gross_amount' => (int) $transaction->total_amount, 
        ),
        'customer_details' => array(
            'first_name' => $transaction->name,
            'email' => $transaction->email,
            'phone' => $transaction->phone_number,
        ),
    );

    $paymentUrl = \Midtrans\Snap::createTransaction($params)->redirect_url;
    
    return redirect($paymentUrl);
}


    public function success()
    {
        return view('pages.booking.success');
    }

    public function check()
    {
        return view('pages.check-booking');
    }
}
