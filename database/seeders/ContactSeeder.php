<?php

namespace Database\Seeders;
use App\Models\contact;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path:'database/json/contact.json');

        $contact = 'json_decode($json)';

        $contacts = collect(json_decode($json));

        $contacts->each(function($contact){
            Contact::create([
                'phone_no'=> $contact->phone_no,
                'address' => $contact->address,
                'city' => $contact->city,
                'student_id' => $contact->student_id
            ]);
        });
    }
}
