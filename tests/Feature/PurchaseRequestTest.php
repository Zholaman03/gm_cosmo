<?php
namespace Tests\Feature;use Tests\TestCase;
class PurchaseRequestTest extends TestCase{public function test_purchase_request_phone_format_is_documented():void{$this->assertMatchesRegularExpression('/^\+7 \([0-9]{3}\) [0-9]{3}-[0-9]{2}-[0-9]{2}$/','+7 (777) 123-45-67');}}
