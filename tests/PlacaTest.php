<?php

use Illuminate\Support\Facades\Validator;
use Insoutt\EcValidatorLaravel\Tests\TestCase;

class PlacaTest extends TestCase
{
    public function test_invalid_placa()
    {
        $validator = Validator::make(
            ['myparam' => 'abc09'],
            ['myparam' => 'ec_placa']
        );
        $this->assertFalse($validator->passes());

        $validator = Validator::make(
            ['myparam' => 'TBB7233'],
            ['myparam' => 'ec_placa_moto']
        );

        $this->assertFalse($validator->passes());

        $validator = Validator::make(
            ['myparam' => 'IX617C'],
            ['myparam' => 'ec_placa_car']
        );

        $this->assertFalse($validator->passes());
    }

    public function test_valid_placa()
    {
        $validator = Validator::make(
            ['myparam' => 'TBB7233'],
            ['myparam' => 'ec_placa']
        );

        $this->assertTrue($validator->passes());

        $validator = Validator::make(
            ['myparam' => 'IX617C'],
            ['myparam' => 'ec_placa']
        );

        $this->assertTrue($validator->passes());
    }

    public function test_valid_car_placa()
    {
        $validator = Validator::make(
            ['myparam' => 'TBB7233'],
            ['myparam' => 'ec_placa_car']
        );

        $this->assertTrue($validator->passes());
    }

    public function test_valid_moto_placa()
    {
        $validator = Validator::make(
            ['myparam' => 'IX617C'],
            ['myparam' => 'ec_placa_moto']
        );

        $this->assertTrue($validator->passes());
    }

    public function test_diplomatic_placa()
    {
        $validator = Validator::make(
            ['myparam' => 'CD1234'],
            ['myparam' => 'ec_placa_diplomatic']
        );

        $this->assertTrue($validator->passes());

        $validator = Validator::make(
            ['myparam' => 'XX1234'],
            ['myparam' => 'ec_placa_diplomatic']
        );

        $this->assertFalse($validator->passes());
    }

    public function test_temporary_placa()
    {
        $validator = Validator::make(
            ['myparam' => 'IT1234'],
            ['myparam' => 'ec_placa_temporary']
        );

        $this->assertTrue($validator->passes());

        $validator = Validator::make(
            ['myparam' => 'CD1234'],
            ['myparam' => 'ec_placa_temporary']
        );

        $this->assertFalse($validator->passes());
    }

    public function test_armed_forces_placa()
    {
        $validator = Validator::make(
            ['myparam' => 'FAE1234'],
            ['myparam' => 'ec_placa_armed_forces']
        );

        $this->assertTrue($validator->passes());

        $validator = Validator::make(
            ['myparam' => 'ABC1234'],
            ['myparam' => 'ec_placa_armed_forces']
        );

        $this->assertFalse($validator->passes());
    }
}
