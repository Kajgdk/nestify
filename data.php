<?php

$services = [
    [
        "id" => 1,
        "title" => "PG with Meals",
        "desc" => "Healthy meal plans, furnished rooms, Wi-Fi, and housekeeping for a stress-free student stay.",
        "icon" => "🍽️"
    ],
    [
        "id" => 2,
        "title" => "PG without Meals",
        "desc" => "Flexible and budget-friendly stays for students who prefer independent food choices.",
        "icon" => "🏠"
    ],
    [
        "id" => 3,
        "title" => "Hostels",
        "desc" => "Secure, affordable hostels with shared facilities, study areas, and 24/7 support.",
        "icon" => "🛏️"
    ],
    [
        "id" => 4,
        "title" => "Villas & Flats",
        "desc" => "Premium villas and flats for privacy, comfort, and modern lifestyle needs.",
        "icon" => "🏢"
    ],
];

$pgs = [
    [
        "id" => 1,
        "name" => "Nestify Prime PG",
        "location" => "Near City University",
        "price" => "₹8,500 / month",
        "tag" => "Meals Included",
        "image" => "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Premium PG with furnished rooms, Wi-Fi, meals, housekeeping, and student-friendly environment.",
        "room_type" => "Single / Shared",
        "food" => "Included",
        "wifi" => "High-Speed WiFi",
        "security" => "24/7 Security"
    ],
    [
        "id" => 2,
        "name" => "Scholars Residency",
        "location" => "Knowledge Park",
        "price" => "₹7,900 / month",
        "tag" => "Boys & Girls",
        "image" => "https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Comfortable PG for students with peaceful atmosphere, modern rooms, and optional meals.",
        "room_type" => "Double / Triple",
        "food" => "Optional",
        "wifi" => "Free WiFi",
        "security" => "CCTV Security"
    ],
    [
        "id" => 3,
        "name" => "Campus Comfort PG",
        "location" => "North Academic Zone",
        "price" => "₹9,200 / month",
        "tag" => "AC Rooms",
        "image" => "https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Well-designed AC rooms with premium facilities and a perfect study-friendly environment.",
        "room_type" => "Single / Twin Sharing",
        "food" => "Available",
        "wifi" => "Unlimited WiFi",
        "security" => "Guard + CCTV"
    ],
];

$hostels = [
    [
        "id" => 1,
        "name" => "Urban Stay Hostel",
        "location" => "Central Square",
        "price" => "₹6,200 / month",
        "tag" => "Shared Rooms",
        "image" => "https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Modern student hostel with shared rooms, study-friendly atmosphere, secure environment, and essential daily facilities.",
        "room_type" => "Shared Rooms",
        "food" => "Available",
        "wifi" => "Free WiFi",
        "security" => "24/7 Security"
    ],
    [
        "id" => 2,
        "name" => "BlueNest Hostel",
        "location" => "Tech Avenue",
        "price" => "₹6,800 / month",
        "tag" => "High Security",
        "image" => "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Safe and reliable hostel with high security, comfortable rooms, hygienic surroundings, and easy student access.",
        "room_type" => "Double / Triple Sharing",
        "food" => "Available",
        "wifi" => "Unlimited WiFi",
        "security" => "CCTV + Guard"
    ],
    [
        "id" => 3,
        "name" => "Student Hub Hostel",
        "location" => "East Campus Road",
        "price" => "₹5,950 / month",
        "tag" => "Affordable",
        "image" => "https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Budget-friendly hostel designed for students who want affordability, comfort, and a good campus-side location.",
        "room_type" => "Shared Rooms",
        "food" => "Optional",
        "wifi" => "High-Speed WiFi",
        "security" => "24/7 Security"
    ],
];

$villas = [
    [
        "id" => 1,
        "name" => "Palm Residency Villa",
        "location" => "Lake View",
        "price" => "₹18,000 / month",
        "tag" => "Premium Living",
        "image" => "https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Luxury villa with stylish interiors, privacy, spacious rooms, and premium modern facilities.",
        "room_type" => "Private Rooms",
        "food" => "Not Included",
        "wifi" => "High-Speed WiFi",
        "security" => "Gated Security"
    ],
    [
        "id" => 2,
        "name" => "Maple House Flat",
        "location" => "Garden Street",
        "price" => "₹15,500 / month",
        "tag" => "Private Rooms",
        "image" => "https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Modern student flat with private room setup, peaceful neighborhood, and quality lifestyle amenities.",
        "room_type" => "Private / Shared",
        "food" => "Optional",
        "wifi" => "Unlimited WiFi",
        "security" => "Secure Entry"
    ],
    [
        "id" => 3,
        "name" => "Suncrest Villa",
        "location" => "Elite Block",
        "price" => "₹20,500 / month",
        "tag" => "Luxury Stay",
        "image" => "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80",
        "desc" => "Premium luxury stay for students or professionals looking for top comfort and elegant private living.",
        "room_type" => "Private Suites",
        "food" => "Not Included",
        "wifi" => "Premium WiFi",
        "security" => "24/7 Security"
    ],
];

$tiffinPlans = [
    [
        "id" => 1,
        "tag" => "Popular",
        "name" => "Basic Tiffin Plan",
        "desc" => "Simple, affordable daily meals for students. Perfect for budget-friendly living with consistent taste.",
        "price" => "₹2500/month",
        "image" => "https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1200&q=80"
    ],
    [
        "id" => 2,
        "tag" => "Healthy",
        "name" => "Healthy Meal Plan",
        "desc" => "Nutritious, home-style meals with balanced diet options for better health and energy.",
        "price" => "₹3500/month",
        "image" => "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1200&q=80"
    ],
    [
        "id" => 3,
        "tag" => "Fast Delivery",
        "name" => "Express Delivery Plan",
        "desc" => "Guaranteed on-time delivery near PGs, hostels, and flats with premium packaging.",
        "price" => "₹4000/month",
        "image" => "https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=1200&q=80"
    ]
];

?>