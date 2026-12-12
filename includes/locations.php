<?php
/**
 * Indian states and their major cities, for the enquiry forms.
 *
 * Kept as a plain array rather than database tables: the list changes very
 * rarely and this keeps the enquiry form working with zero queries.
 *
 * The city dropdown filters from this same data on the client, and the server
 * validates against it on submit, so a forged POST cannot store junk.
 */

function india_states(): array
{
    return [
        'Andhra Pradesh'    => ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Tirupati', 'Rajahmundry', 'Kakinada'],
        'Arunachal Pradesh' => ['Itanagar', 'Naharlagun', 'Pasighat'],
        'Assam'             => ['Guwahati', 'Silchar', 'Dibrugarh', 'Jorhat', 'Nagaon', 'Tinsukia'],
        'Bihar'             => ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Ara'],
        'Chandigarh'        => ['Chandigarh'],
        'Chhattisgarh'      => ['Raipur', 'Bhilai', 'Bilaspur', 'Korba', 'Durg', 'Raigarh'],
        'Delhi'             => ['New Delhi', 'Dwarka', 'Rohini', 'Saket', 'Pitampura', 'Janakpuri', 'Karol Bagh'],
        'Goa'               => ['Panaji', 'Margao', 'Vasco da Gama', 'Mapusa'],
        'Gujarat'           => ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Jamnagar', 'Gandhinagar', 'Anand'],
        'Haryana'           => ['Gurugram', 'Faridabad', 'Panipat', 'Ambala', 'Hisar', 'Karnal', 'Rohtak', 'Sonipat'],
        'Himachal Pradesh'  => ['Shimla', 'Dharamshala', 'Solan', 'Mandi', 'Kullu', 'Baddi'],
        'Jammu and Kashmir' => ['Srinagar', 'Jammu', 'Anantnag', 'Baramulla'],
        'Jharkhand'         => ['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro', 'Deoghar', 'Hazaribagh'],
        'Karnataka'         => ['Bengaluru', 'Mysuru', 'Hubballi', 'Mangaluru', 'Belagavi', 'Davangere', 'Ballari', 'Shivamogga'],
        'Kerala'            => ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Kollam', 'Kannur', 'Alappuzha'],
        'Ladakh'            => ['Leh', 'Kargil'],
        'Madhya Pradesh'    => ['Bhopal', 'Indore', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Satna', 'Rewa'],
        'Maharashtra'       => ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane', 'Aurangabad', 'Solapur', 'Kolhapur', 'Navi Mumbai'],
        'Manipur'           => ['Imphal', 'Thoubal'],
        'Meghalaya'         => ['Shillong', 'Tura'],
        'Mizoram'           => ['Aizawl', 'Lunglei'],
        'Nagaland'          => ['Kohima', 'Dimapur'],
        'Odisha'            => ['Bhubaneswar', 'Cuttack', 'Rourkela', 'Berhampur', 'Sambalpur', 'Puri'],
        'Puducherry'        => ['Puducherry', 'Karaikal'],
        'Punjab'            => ['Ludhiana', 'Amritsar', 'Jalandhar', 'Patiala', 'Bathinda', 'Mohali', 'Pathankot'],
        'Rajasthan'         => ['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Ajmer', 'Bikaner', 'Alwar', 'Bhilwara', 'Sikar', 'Sri Ganganagar'],
        'Sikkim'            => ['Gangtok', 'Namchi'],
        'Tamil Nadu'        => ['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem', 'Tirunelveli', 'Erode', 'Vellore'],
        'Telangana'         => ['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Khammam', 'Secunderabad'],
        'Tripura'           => ['Agartala', 'Udaipur'],
        'Uttar Pradesh'     => ['Lucknow', 'Kanpur', 'Noida', 'Ghaziabad', 'Agra', 'Varanasi', 'Prayagraj', 'Meerut', 'Bareilly', 'Gorakhpur', 'Aligarh'],
        'Uttarakhand'       => ['Dehradun', 'Haridwar', 'Roorkee', 'Haldwani', 'Rishikesh', 'Nainital'],
        'West Bengal'       => ['Kolkata', 'Howrah', 'Siliguri', 'Durgapur', 'Asansol', 'Bardhaman', 'Kharagpur'],
        'Andaman and Nicobar Islands' => ['Port Blair'],
        'Dadra and Nagar Haveli and Daman and Diu' => ['Silvassa', 'Daman', 'Diu'],
        'Lakshadweep'       => ['Kavaratti'],
    ];
}

/** Programmes offered, used by every enquiry form. */
function course_options(): array
{
    return [
        'DGCA Ground Training',
        'Cadet Pilot Program',
        'Flight Training Guidance',
        'Airline Prep',
        'Type Rating',
        'Personality Enhancement Program',
        'Not sure yet, please advise',
    ];
}

/** Education status options. */
function education_options(): array
{
    return [
        'Currently in Class 11 or 12',
        'Completed 10+2 with Physics and Maths',
        'Completed 10+2 without Physics or Maths',
        'Pursuing graduation',
        'Graduate',
        'Already hold a CPL',
    ];
}

/** True when the state is one we know. */
function is_valid_state(string $state): bool
{
    return $state !== '' && array_key_exists($state, india_states());
}

/** True when the city belongs to that state. */
function is_valid_city(string $state, string $city): bool
{
    if (!is_valid_state($state)) {
        return false;
    }
    return in_array($city, india_states()[$state], true);
}
