<?php

use App\Models\Property;
use App\Models\OtherRental;
use App\Models\Setting;
use App\Notifications\GenericNotification;

if(!function_exists('stripePayment')){
    function stripePayment ($name,$desc,$price){
        $settings = Setting::first();
        \Stripe\Stripe::setApiKey($settings->stripe_secret_key);
        $payment = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
            'price_data' => [
              'currency' => strtolower($settings->currency_code),
              'product_data' => [
                'name' => $name,
                'description' => $desc,
              ],
              'unit_amount' => $price * 100,
            ],
            'quantity' => 1, 
            ]], 
            'mode' => 'payment',
            'success_url' => route('user.success'),
            'cancel_url' => url('user.membership'),
        ]);
        return $payment;
    }
}

if(!function_exists('generateStrongPassword')){
    function generateStrongPassword($length = 12) {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $password;
    }
}
if(!function_exists('getMediaByType')){
    function getMediaByType($propertyId, $type,$model='property'){

        if($model == 'property'){
            $property = Property::find($propertyId);

            if (!$property || empty($property->gallery)) {
                return ["default.png"]; // Return an empty array if no gallery is found
            }

            // Decode the JSON or split the gallery field
            $gallery = json_decode($property->gallery, true);

            if (!$gallery || !is_array($gallery)) {
                return ["default.png"]; // Return an empty array if decoding fails
            }
        }else{
            $rental = OtherRental::find($propertyId);

            if (!$rental || empty($rental->gallery)) {
                return ["default.png"]; // Return an empty array if no gallery is found
            }

            // Decode the JSON or split the gallery field
            $gallery = json_decode($rental->gallery, true);

            if (!$gallery || !is_array($gallery)) {
                return ["default.png"]; // Return an empty array if decoding fails
            }
        }

        // Define patterns for images and videos
        $patterns = [
            'image' => '/\.(jpg|jpeg|png|gif|webp)$/i',
            'video' => '/\.(mp4|avi|mov|mkv|webm)$/i'
        ];

        // Validate the type and filter based on it
        if (!isset($patterns[$type])) {
            return ["default.png"]; // Return an empty array for invalid types
        }

        return array_filter($gallery, function ($item) use ($patterns, $type) {
            return preg_match($patterns[$type], $item);
        });
    }
}
if (!function_exists('identifyInputType')) {
    function identifyInputType($input)
    {
        // Remove spaces and standardize format
        $input = trim($input);

        // Check if it's an email
        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            return "email";
        }

        // Cambodian local numbers have 9 or 10 digits including the leading zero.
        // Retain the existing 10-15 digit international number support.
        $phoneRegex = '/^(?:0[0-9]{8,9}|\+?[0-9]{10,15})$/D';
        if (preg_match($phoneRegex, $input)) {
            return "phone";
        }

        return "unknown";
    }
}
if (!function_exists('sendMail')) {
    function sendMail($name, $email, $subject, $content)
    {
        try{
            $to_name = $name;
            $to_email = $email;
            $content = $content;
            $data = array(
                "name" => $to_name,
                "email"=> $to_email,
                "content" => $content, 
                "subject" => $subject, 
                );
            Mail::send('mail.general', ['data' => $data], function($message) use ($to_name, $to_email,$content,$subject) {
                $message->to($to_email,$to_name)
                ->subject($subject)
                ->replyTo($to_email,$to_name);
                $message->from(config('mail.from.address'),config('app.name'));
            });
        } catch (\Exception $e) {
        }
    }
}
if (!function_exists('sendNotification')) {
    /**
     * Send a notification to one or many users/admins
     *
     * @param mixed $recipients User|Admin|Collection|array
     * @param string $message
     * @param string|null $url
     * @return void
     */
    function sendNotification($recipients, string $message, ?string $url = null)
    {
        $notification = new GenericNotification($message, $url);

        if (is_array($recipients) || $recipients instanceof \Illuminate\Support\Collection) {
            foreach ($recipients as $recipient) {
                $recipient->notify($notification);
            }
        } else {
            $recipients->notify($notification);
        }
    }
}
if(!function_exists('set_env')){
    function set_env($key, $value){
        $envPath = base_path('.env');
        $content = file_get_contents($envPath);

        $keyValuePattern = "/^" . preg_quote($key, '/') . "=(.*)$/m";

        if (preg_match($keyValuePattern, $content)) {
            // Update existing key
            $content = preg_replace($keyValuePattern, "{$key}={$value}", $content);
        } else {
            // Append new key
            $content .= "\n{$key}={$value}";
        }

        file_put_contents($envPath, $content);
    }
}
if(!function_exists('formatViews')){
    function formatViews($number){
        if ($number < 1000) {
            return $number;
        } elseif ($number < 1000000) {
            return round($number / 1000, 1) . 'K';
        } elseif ($number < 1000000000) {
            return round($number / 1000000, 1) . 'M';
        } else {
            return round($number / 1000000000, 1) . 'B';
        }
    }
}
if(!function_exists('timeAgo')){
    function time_ago($timestamp){
        $time_ago        = strtotime($timestamp);
        $current_time    = time();
        $time_difference = $current_time - $time_ago;
        $seconds         = $time_difference;

        $minutes = round($seconds / 60); // value 60 is seconds  
        $hours   = round($seconds / 3600); //value 3600 is 60 minutes * 60 sec  
        $days    = round($seconds / 86400); //86400 = 24 * 60 * 60;  
        $weeks   = round($seconds / 604800); // 7*24*60*60;  
        $months  = round($seconds / 2629440); //((365+365+365+365+366)/5/12)*24*60*60  
        $years   = round($seconds / 31553280); //(365+365+365+365+366)/5 * 24 * 60 * 60
                    
        if ($seconds <= 60){

        echo "Just Now";

        } else if ($minutes <= 60){

            if ($minutes == 1){

              echo "one minute ago";

            } else {

              echo "$minutes minutes ago";

            }

        } else if ($hours <= 24){

            if ($hours == 1){

              echo "an hour ago";

            } else {

              echo "$hours hrs ago";

            }

        } else if ($days <= 7){

            if ($days == 1){

              echo "yesterday";

            } else {

              echo "$days days ago";

            }

        } else if ($weeks <= 4.3){

            if ($weeks == 1){

              echo "a week ago";

            } else {

              echo "$weeks weeks ago";

            }

        } else if ($months <= 12){

            if ($months == 1){

              echo "a month ago";

            } else {

              echo "$months months ago";

            }

        } else {

            if ($years == 1){

              echo "one year ago";

            } else {

              echo "$years years ago";

            }
        }
    }
}
