<?php
namespace App\Mail;use App\Models\PurchaseRequest;use Illuminate\Bus\Queueable;use Illuminate\Mail\Mailable;use Illuminate\Queue\SerializesModels;
class NewPurchaseRequestMail extends Mailable{use Queueable,SerializesModels;public function __construct(public PurchaseRequest $purchaseRequest){}public function build(){return $this->subject('Новая заявка Gmcosmo')->view('emails.purchase-request',['request'=>$this->purchaseRequest]);}}
