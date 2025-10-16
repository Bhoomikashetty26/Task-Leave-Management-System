<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile Form</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Custom Styles -->
    <style>
        /* Welcome Alert Styles */
        .welcome-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            animation: fadeIn 0.5s forwards;
        }
       
        @keyframes fadeIn {
            to { opacity: 1; }
        }
       
        .welcome-alert {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transform: translateY(20px);
            animation: slideUp 0.5s 0.3s forwards;
        }
       
        @keyframes slideUp {
            to { transform: translateY(0); }
        }
       
        .welcome-icon {
            font-size: 60px;
            color: #008080;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
       
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }
       
        .welcome-title {
            font-size: 24px;
            color: #2d3748;
            margin-bottom: 15px;
            font-weight: 600;
        }
       
        .welcome-message {
            color: #4a5568;
            margin-bottom: 25px;
            line-height: 1.6;
        }
       
        .welcome-button {
            background: linear-gradient(135deg, #008080, #00a3a3);
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 131, 131, 0.3);
        }
       
        .welcome-button:hover {
            background: linear-gradient(135deg, #006666, #008080);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 131, 131, 0.4);
        }
       
        .welcome-button:active {
            transform: translateY(0);
        }
       
        /* Hide the employee profile initially */
        #employee-profile {
            display: none;
        }
        .welcome-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 46, 64, 0.9);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    font-family: 'Segoe UI', Arial, sans-serif;
}

.welcome-alert {
    background: white;
    border-radius: 8px;
    padding: 30px;
    width: 90%;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border-top: 4px solid #008080;
    position: relative;
}

.close-button {
    position: absolute;
    top: 12px;
    right: 12px;
    background: none;
    border: none;
    color: #718096;
    font-size: 18px;
    cursor: pointer;
    padding: 8px;
    transition: color 0.2s;
}

.close-button:hover {
    color: #002e40;
}

.welcome-icon {
    color: #008080;
    font-size: 48px;
    margin-bottom: 15px;
}

.welcome-title {
    color: #002e40;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 15px;
}

.welcome-message {
    color: #4a5568;
    font-size: 16px;
    line-height: 1.5;
    margin-bottom: 25px;
}

.welcome-button {
    background: #008080;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 12px 24px;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.welcome-button:hover {
    background: #006666;
}

.security-notice {
    margin-top: 20px;
    font-size: 13px;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.security-notice i {
    color: #008080;
}
/* Global Styles */
* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: rgb(228, 248, 248);
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #008080;
            font-size: 24px;
            font-weight: 600;
            position: relative;
            padding-bottom: 15px;
        }

        h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #008080, #00b3b3);
        }

        /* Progress Bar */
        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
            padding: 0 20px;
        }

        .progress-bar::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 20px;
            right: 20px;
            height: 4px;
            background: #e0e0e0;
            z-index: 1;
            border-radius: 2px;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 20px;
            width: calc((100% - 40px) * var(--progress, 0));
            height: 4px;
            background: linear-gradient(90deg, #008080, #00b3b3);
            z-index: 2;
            border-radius: 2px;
            transition: width 0.4s ease;
        }

        .step {
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            background: #e0e0e0;
            color: #777;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .step.active {
            background: #008080;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 10px rgba(0, 128, 128, 0.3);
        }

        .step.completed {
            background: #00b3b3;
            color: white;
        }

        .step.completed::after {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            font-size: 14px;
        }

        .step-label {
            position: absolute;
            top: 45px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: 500;
            color: #777;
            white-space: nowrap;
        }

        .step.active .step-label,
        .step.completed .step-label {
            color: #008080;
            font-weight: 600;
        }

        /* Form Steps */
        .form-step {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .form-step.active {
            display: block;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 250px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #555;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
            background-color: #f9f9f9;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #008080;
            box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.1);
            background-color: #fff;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Navigation Buttons */
        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        button {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        #prevBtn {
            background: #008080;
            color: white;
        }

        #prevBtn:hover {
            background: #008080;
        }

        #nextBtn {
            background: #008080;
            color: white;
            margin-left: auto;
        }

        #nextBtn:hover {
            background: #006666;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        #submitBtn {
            background: linear-gradient(90deg, #008080, #00b3b3);
            color: white;
            padding: 12px 30px;
            display: none;
        }

        #submitBtn:hover {
            background: linear-gradient(90deg, #006666, #008080);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Review Section */
        .review-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .review-section h4 {
            color: #008080;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
        }

        .review-item {
            margin-bottom: 15px;
        }

        .review-item:last-child {
            margin-bottom: 0;
        }

        .review-item p {
            margin: 5px 0;
            font-size: 15px;
            color: #444;
        }

        .review-label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            width: 220px;
        }

        /* Profile Header */
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .profile-title {
            font-size: 24px;
            color: #008080;
            font-weight: 600;
        }

        .profile-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 8px 16px;
            background: #008080;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #006666;
        }

        /* Print Button */
        #printBtn {
            background: #4CAF50;
            margin-right: 10px;
        }

        #printBtn:hover {
            background: #3e8e41;
        }

        /* Photo Upload Styles */
        .photo-upload-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        .photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 15px;
            border: 3px solid #008080;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-upload-btn {
            position: relative;
            display: inline-block;
        }

        .photo-upload-btn input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        #uploadPhotoBtn {
            background: #6c757d;
        }

        #uploadPhotoBtn:hover {
            background: #5a6268;
        }

        /* Document Upload Styles */
        .document-upload {
            margin-bottom: 10px;
        }

        .document-upload label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #555;
        }

        .document-upload-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .document-upload-btn {
            position: relative;
            display: inline-block;
        }

        .document-upload-btn input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 60%;
            height: 60%;
            cursor: pointer;
        }

        .document-upload-btn button {
            padding: 8px 16px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .document-upload-btn button:hover {
            background: #5a6268;
        }

        .document-preview {
            font-size: 14px;
            color: #555;
        }
        .file-name-display {
            font-size: 14px;
            color: #555;
        }
        /* Required Field Indicator */
        .required-field::after {
            content: ' *';
            color: red;
        }

        /* Optional Field Indicator */
        .optional-field::after {
            content: ' (optional)';
            color: #777;
            font-size: 0.9em;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 15px;
            }

            .form-row {
                flex-direction: column;
            }

            .form-group {
                min-width: 100%;
            }

            .progress-bar {
                padding: 0 10px;
            }

            .step {
                width: 32px;
                height: 32px;
                line-height: 32px;
                font-size: 14px;
            }

            .step-label {
                font-size: 10px;
                top: 38px;
            }

            .profile-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .photo-preview {
                width: 120px;
                height: 120px;
            }

            .review-label {
                width: 150px;
            }
        }

        @media print {
            body * {
                visibility: hidden;
            }
            .container, .container * {
                visibility: visible;
            }
            .container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
            }
            .navigation-buttons, .progress-bar {
                display: none !important;
            }
        }
       
/* Base Styles */
.required {
    color: #e74c3c;
    font-size: 0.9em;
}

.combined-field {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    align-items: flex-end;
}

.combined-field .form-group {
    flex: 1;
    margin-bottom: 0;
}

/* Compact Upload Styling */
.compact-upload-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 5px;
}

.compact-upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background-color: #f0f2f5;
    border: 1px solid #d1d7dc;
    border-radius: 4px;
    color: #2d3748;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.compact-upload-btn:hover {
    background-color: #e2e6ea;
    border-color: #b8c2cc;
}

.compact-upload-btn i {
    font-size: 12px;
    color: #4a5568;
}

.compact-file-name {
    font-size: 13px;
    color: #6b7280;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 150px;
}

input[type="file"] {
    display: none;
}

/* File Selected State */
input[type="file"]:valid + .compact-file-name {
    color: #2e7d32;
    font-weight: 500;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .combined-field {
        flex-direction: column;
        gap: 10px;
    }
   
    .compact-file-name {
        max-width: 100%;
    }
}
/* Add these styles to your existing CSS */
.radio-group {
    display: flex;
    gap: 20px;
    margin-top: 8px;
}

.radio-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    color: #475569;
    cursor: pointer;
}

.radio-label input[type="radio"] {
    width: auto;
    margin: 0;
}
/* Base Styles */
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

body {
    background-color: #f8fafc;
    color: #334155;
    line-height: 1.6;
}

.form-step {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

h3 {
    color: #1e293b;
    font-size: 1.5rem;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.section-header {
    margin: 30px 0 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.section-header h4 {
    color: #008080;
    font-size: 1.2rem;
    font-weight: 600;
}

.education-section h5, .employment-section h5 {
    color: #008080;
    font-size: 1.05rem;
    margin-bottom: 15px;
    font-weight: 500;
}

.education-section, .experience-section, .employment-section {
    margin-bottom: 25px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #008080;
}

/* Form Elements */
.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.form-group {
    flex: 1;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 0.9rem;
    color: #475569;
    font-weight: 500;
}

input[type="text"],
input[type="number"],
input[type="date"],
select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.9rem;
    transition: all 0.2s;
}

input[type="text"]:focus,
input[type="number"]:focus,
input[type="date"]:focus,
select:focus {
    outline: none;
    border-color: #008080;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.required {
    color: #ef4444;
}

/* Experience Input Group */
.exp-input-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.exp-input-group input {
    width: 80px;
}

.exp-input-group span {
    font-size: 0.9rem;
    color: #64748b;
}

/* Date Range Group */
.date-range-group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.date-range-group input[type="date"] {
    flex: 1;
    min-width: 120px;
}

.date-range-group span {
    color: #64748b;
    font-size: 0.9rem;
}

.present-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: 10px;
    font-size: 0.85rem;
    color: #64748b;
}

.present-checkbox input {
    width: auto;
}

/* File Upload Styles */
.file-upload-container {
    margin-top: 5px;
}

.file-upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    background-color: #f0f5ff;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    color: #008080;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s;
}

.file-upload-btn:hover {
    background-color: #dbeafe;
    border-color: #93c5fd;
}

.file-upload-btn i {
    font-size: 0.9rem;
}

.file-name {
    margin-left: 10px;
    font-size: 0.85rem;
    color: #64748b;
}

.file-hint {
    display: block;
    margin-top: 5px;
    font-size: 0.75rem;
    color: #94a3b8;
}

input[type="file"] {
    display: none;
}

/* Buttons */
.add-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    background-color: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 6px;
    color: #008080;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 10px;
}

.add-more-btn:hover {
    background-color: #dcfce7;
    border-color: #008080;
}

.remove-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    background-color: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 6px;
    color: #b91c1c;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 10px;
}

.remove-btn:hover {
    background-color: #fee2e2;
    border-color: #fca5a5;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
   
    .education-section, .experience-section, .employment-section {
        padding: 15px;
    }
   
    .date-range-group {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
   
    .present-checkbox {
        margin-left: 0;
        margin-top: 5px;
    }
}
/ Sidebar /
    .sidebar {
        width: 250px;
        background: linear-gradient(135deg, #008080, #005c99);
        color: white;
        padding: 20px;
        min-height: 100vh;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        margin-bottom: 10px;
    }

    .sidebar ul li a {
        color: white;
        text-decoration: none;
        padding: 10px;
        display: block;
        border-radius: 5px;
        transition: 0.3s;
    }

    .sidebar ul li a:hover, .sidebar ul li a.active {
        background: rgba(255, 255, 255, 0.2);
    }
    /* Health & Emergency Section Specific Styles */
.health-section, .emergency-section {
    margin-bottom: 30px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #008080;
}

.health-section {
    border-left-color: #008080; /* Green accent */
}

.emergency-section {
    border-left-color: #008080; /* Red accent */
}

.section-header {
    margin: 0 0 20px 0;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.section-header h4 {
    color: #008080;
    font-size: 1.1rem;
    font-weight: 600;
}

.styled-select {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 1em;
}

textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.9rem;
    resize: vertical;
    min-height: 80px;
    transition: all 0.2s;
}

textarea:focus {
    outline: none;
    border-color: #008080;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.full-width {
    flex: 1 1 100%;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .health-section, .emergency-section {
        padding: 15px;
    }
   
    .form-row {
        flex-direction: column;
    }
   
    .form-group {
        width: 100%;
    }
}
/* Main Review Section Styles */
#step6 {
    padding: 25px;
    background-color: #f8fafc;
    border-radius: 10px;
    max-width: 1200px;
    margin: 0 auto;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
}

.review-title {
    color: #2d3748;
    font-size: 1.8rem;
    margin-bottom: 25px;
    text-align: center;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
}

.review-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    background: #008080;
    border-radius: 3px;
}

/* Photo Review */
.photo-review-container {
    display: flex;
    justify-content: center;
    margin-bottom: 30px;
}

.photo-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background-color: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 4px solid #fff;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.photo-preview i.fa-user {
    font-size: 50px;
    color: #64748b;
}

/* Review Sections Container */
.review-sections-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
    margin-bottom: 30px;
}

/* Review Section Styles */
.review-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.review-section:hover {
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.section-header {
    color: white;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-header i {
    font-size: 1.2rem;
}

.section-header h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.section-content {
    padding: 20px;
}

/* Information Grid Layout */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 15px;
}

.info-item {
    display: flex;
    flex-direction: column;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

.info-label {
    font-weight: 600;
    color: #4a5568;
    font-size: 0.85rem;
    margin-bottom: 4px;
}

.info-value {
    color: #2d3748;
    font-size: 0.9rem;
    word-break: break-word;
}

/* Subsection Styles */
.subsection {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px dashed #e2e8f0;
}

.subsection:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.subsection-title {
    font-size: 0.95rem;
    color: #2d3748;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
}

.subsection-title i {
    color: #008080;
    font-size: 0.9rem;
}

/* Submit Section */
.submit-section {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

.back-button {
    background: #e2e8f0;
    color: #4a5568;
    border: none;
    padding: 12px 25px;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.back-button:hover {
    background: #cbd5e0;
    transform: translateY(-2px);
}

.submit-button {
    color: white;
    border: none;
    padding: 12px 25px;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.submit-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
   
    .submit-section {
        flex-direction: column-reverse;
        gap: 15px;
    }
   
    .back-button, .submit-button {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    #step6 {
        padding: 15px;
    }
   
    .section-header {
        padding: 12px 15px;
    }
   
    .section-content {
        padding: 15px;
    }
}
    </style>
</head>
<body>
<div class="welcome-overlay" id="welcomeAlert">
    <div class="welcome-alert">
        <button class="close-button" id="closeButton">
            <i class="fas fa-times"></i>
        </button>
        <div class="welcome-icon">
            <i class="fas fa-user-shield"></i>
        </div>
        <h2 class="welcome-title">Welcome!</h2>
        <p class="welcome-message">
            You've successfully logged in.
            <br><br>
            Access your profile to view or update your<br>
            personal and professional information.
        </p>
        <button class="welcome-button" id="continueButton">
            <i class="fas fa-user-edit"></i> Access My Profile
        </button>
        <div class="security-notice">
            <i class="fas fa-lock"></i> Secure connection
        </div>
    </div>
</div>
 
    <!-- Employee Profile Content (hidden initially) -->
    <div id="employee-profile">
<body>
    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-title">Employee Profile</div>
            <div class="profile-actions">
                <button class="action-btn" id="printBtn" style="display: none;" onclick="window.print()">
                    <i class="fas fa-print"></i> Print
                </button>
                <div class="photo-upload-btn">
                    <button class="action-btn" id="uploadPhotoBtn">
                        <i class="fas fa-camera"></i> Upload Photo
                    </button>
                    <input type="file" id="photoInput" name="profile_picture" accept="image/*" style="display: none;">
                    <span id="selectedPhotoName" class="file-name-display"></span>
                </div>
            </div>
        </div>

        <!-- Photo Upload Preview -->
        <div class="photo-upload-container" id="photoUploadContainer" style="display: none;">
            <div class="photo-preview" id="photoPreview">
                <i class="fas fa-user" style="font-size: 60px; color: #008080;"></i>
            </div>
            <button class="action-btn" id="removePhotoBtn" style="background: #dc3545;">
                <i class="fas fa-trash"></i> Remove Photo
            </button>
        </div>

        <!-- Progress Indicator -->
        <div class="progress-bar">
            <div class="step active">
                <span>1</span>
                <span class="step-label">Personal Info</span>
            </div>
            <div class="step">
                <span>2</span>
                <span class="step-label">Contact Info</span>
            </div>
            <div class="step">
                <span>3</span>
                <span class="step-label">Documents</span>
            </div>
            <div class="step">
                <span>4</span>
                <span class="step-label">Education</span>
            </div>
            <div class="step">
                <span>5</span>
                <span class="step-label">Emergency</span>
            </div>
            <div class="step">
                <span>6</span>
                <span class="step-label">Review</span>
            </div>
        </div>

        <!-- Form Steps -->
        <form id="employeeProfileForm" action="{{ route('userleave.handleProfile', ['id' => auth()->id()]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ auth()->id() }}">
            <!-- Step 1: Personal Information -->
            <div class="form-step active" id="step1">
                <h3>Personal Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label class="required-field">Employee ID</label>
                        <input type="text" id="employee_id" name="employee_id" value="{{ old('employee_id', auth()->user()->employee_id) }}" readonly>
                    </div>
                    <div class="form-group">
                        <label class="required-field">Full Name</label>
                        <input type="text" id="full_name" name="full_name" value="{{ auth()->user()->first_name . ' ' . auth()->user()->last_name }}" readonly class="form-control" />
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="required-field">Gender</label>
                        <input type="text" id="gender" name="gender" class="form-control" value="{{ ucfirst(auth()->user()->gender) }}" readonly>
                    </div>
                    <div class="form-group">
                        <label class="required-field">Date of Birth</label>
                        <input type="date" id="dob" name="dob" class="form-control" value="{{ ucfirst(auth()->user()->dob) }}" readonly />
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                    <label>Marital Status</label>
<select name="marital_status" id="maritalStatus" required>
    <option value="">-- Select Marital Status --</option>
    <option value="single" {{ old('marital_status', $user->marital_status) == 'single' ? 'selected' : '' }}>Single</option>
    <option value="married" {{ old('marital_status', $user->marital_status) == 'married' ? 'selected' : '' }}>Married</option>
    <option value="divorced" {{ old('marital_status', $user->marital_status) == 'divorced' ? 'selected' : '' }}>Divorced</option>
    <option value="widowed" {{ old('marital_status', $user->marital_status) == 'widowed' ? 'selected' : '' }}>Widowed</option>
</select>

                    </div>
                    <div class="form-group">
                        <label>Nationality</label>
                        <input type="text" id="country" name="country" value="{{ old('country', $user->country) }}" />
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Father's/Mother's Name</label>
                        <input type="text" id="parentName" name="parentName" value="{{ old('father_name', $user->father_name) }}"/>
                    </div>
                </div>
            </div>

            <!-- Step 2: Contact Information -->
            <div class="form-step" id="step2">
                <h3>Contact Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label class="required-field">Mobile Number</label>
                        <input type="tel" id="mobileNumber" name="mobileNumber" value="{{ old('mobileNumber', auth()->user()->phone) }}" readonly required />

                    </div>
                    <div class="form-group">
                        <label>Alternate Phone Number</label>
                        <input type="tel" id="alternatePhone" name="alternatePhone" value="{{ old('alt_phone', $user->alt_phone) }}"/>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="required-field">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" readonly>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Present Address</label>
                        <textarea id="presentAddress" name="presentAddress" rows="3" >{{ old('present_address', $user->present_address) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Permanent Address</label>
                        <textarea id="permanentAddress" name="permanentAddress" rows="3"> {{ old('permanent_address', $user->permanent_address) }}</textarea>
                    </div>
                </div>
            </div>

           <!-- Step 3: Identification & Documents -->
<div class="form-step" id="step3">
    <h3>Identification & Documents</h3>
   
    <!-- PAN Number with File Upload (Required) -->
    <div class="form-row combined-field">
        <div class="form-group">
            <label>PAN Number <span class="required">*</span></label>
            <input type="text" id="panNumber" name="panNumber" value="{{ old('pan_number', $user->pan_number) }}"  />
        </div>
        <div class="form-group document-upload">
    <label>PAN Card <span class="required">*</span></label>
    <div class="compact-upload-wrapper">
        <label for="panFile" class="compact-upload-btn">
            <i class="fas fa-paperclip"></i> Attach
            <input type="file" id="panFile" name="pan_card_file" accept=".pdf,.jpg,.jpeg,.png">
        </label>

        {{-- Show uploaded file name if exists --}}
        @if (!empty($user->pan_card_file))
            <span class="compact-file-name" id="panFileName">{{ $user->pan_card_file }}</span>
        @else
            <span class="compact-file-name" id="panFileName">No file selected</span>
        @endif
    </div>
</div>

    </div>

    <!-- Aadhaar Number with File Upload (Required) -->
    <div class="form-row combined-field">
        <div class="form-group">
            <label>Aadhaar Number <span class="required">*</span></label>
            <input type="text" id="aadhaarNumber" name="aadhaarNumber" value="{{ old('aadhar_number', $user->aadhar_number) }}"  />
        </div>
        <div class="form-group document-upload">
    <label>Aadhaar Card <span class="required">*</span></label>
    <div class="compact-upload-wrapper">
        <label for="aadhaarFile" class="compact-upload-btn">
            <i class="fas fa-paperclip"></i> Attach
            <input type="file" id="aadhaarFile" name="aadhaar_file" accept=".pdf,.jpg,.jpeg,.png">
        </label>

        {{-- Display existing file name if present --}}
        @if (!empty($user->aadhaar_file))
            <span class="compact-file-name" id="aadhaarFileName">{{ $user->aadhaar_file }}</span>
        @else
            <span class="compact-file-name" id="aadhaarFileName">No file selected</span>
        @endif
    </div>
</div>

    </div>

    <!-- Other Documents (Not compulsory) -->
    <div class="form-row combined-field">
        <div class="form-group">
            <label>Passport Number</label>
            <input type="text" id="passportNumber" name="passportNumber" value="{{ old('passport_number', $user->passport_number) }}" />
        </div>
        <div class="form-group document-upload">
    <label>Passport</label>
    <div class="compact-upload-wrapper">
        <label for="passportFile" class="compact-upload-btn">
            <i class="fas fa-paperclip"></i> Attach
            <input type="file" id="passportFile" name="passport_file" accept=".pdf,.jpg,.jpeg,.png">
        </label>

        {{-- Show uploaded file name or fallback --}}
        @if (!empty($user->passport_file))
            <span class="compact-file-name" id="passportFileName">{{ $user->passport_file }}</span>
        @else
            <span class="compact-file-name" id="passportFileName">No file selected</span>
        @endif
    </div>
</div>

    </div>

    <div class="form-row combined-field">
        <div class="form-group">
            <label>Driving License Number</label>
            <input type="text" id="drivingLicense" name="drivingLicense" value="{{ old('driving_license', $user->driving_license) }}"/>
        </div>
        <div class="form-group document-upload">
    <label>License</label>
    <div class="compact-upload-wrapper">
        <label for="licenseFile" class="compact-upload-btn">
            <i class="fas fa-paperclip"></i> Attach
            <input type="file" id="licenseFile" name="license_file" accept=".pdf,.jpg,.jpeg,.png">
        </label>

        {{-- Show previously uploaded file name if exists --}}
        @if (!empty($user->license_file))
            <span class="compact-file-name" id="licenseFileName">{{ $user->license_file }}</span>
        @else
            <span class="compact-file-name" id="licenseFileName">No file selected</span>
        @endif
    </div>
</div>

    </div>

    <div class="form-row combined-field">
        <div class="form-group">
            <label>Voter ID</label>
            <input type="text" id="voterId" name="voterId" value="{{ old('voter_id_number', $user->voter_id_number) }}" />
        </div>
        <div class="form-group document-upload">
    <label>Voter ID</label>
    <div class="compact-upload-wrapper">
        <label for="voterIdFile" class="compact-upload-btn">
            <i class="fas fa-paperclip"></i> Attach
            <input type="file" id="voterIdFile" name="voter_id_file" accept=".pdf,.jpg,.jpeg,.png">
        </label>

        {{-- Show previously uploaded file name if exists --}}
        @if (!empty($user->voter_id_file))
            <span class="compact-file-name" id="voterIdFileName">{{ $user->voter_id_file }}</span>
        @else
            <span class="compact-file-name" id="voterIdFileName">No file selected</span>
        @endif
    </div>
</div>

    </div>
</div>          
<!-- Step 4: Education & Professional Background -->
<div class="form-step" id="step4">
    <h3>Academic & Professional Background</h3>
   
    <!-- Education Section -->
    <div class="section-header">
        <h4>Academic Qualifications</h4>
    </div>
   
    <!-- Secondary Education (10th) -->
    <div class="education-section">
    <h5>Secondary Education (10th Standard) <span class="required">*</span></h5>
    <div class="form-row">
        <div class="form-group">
            <label>Institution Name <span class="required">*</span></label>
            <input type="text" id="tenthInstitution" name="tenthInstitution" value="{{ old('tenthInstitution', optional(json_decode($user->secondary_education))->institution_name ?? '') }}" >
        </div>
        <div class="form-group">
    <label>Board/University <span class="required">*</span></label>
    <select id="tenthBoard" name="tenthBoard" required>
        <option value="">-- Select Board --</option>
        @php
            // Get the stored value from JSON or old input
            $selectedBoard = old('tenthBoard', optional(json_decode($user->secondary_education))->board ?? '');
           
            // Define all board options
            $boardOptions = [
                'CBSE' => 'CBSE (Central Board of Secondary Education)',
                'ICSE' => 'ICSE (Indian Certificate of Secondary Education)',
                'NIOS' => 'NIOS (National Institute of Open Schooling)',
                'UP Board' => 'UP Board (Uttar Pradesh)',
                'Maharashtra Board' => 'Maharashtra State Board (MSBSHSE)',
                'Tamil Nadu Board' => 'Tamil Nadu State Board (TNBSE)',
                'Karnataka Board' => 'Karnataka Board (KSEEB)',
                'Andhra Pradesh Board' => 'Andhra Pradesh Board (BSEAP)',
                'West Bengal Board' => 'West Bengal Board (WBBSE)',
                'Bihar Board' => 'Bihar Board (BSEB)',
                'Rajasthan Board' => 'Rajasthan Board (RBSE)',
                'Gujarat Board' => 'Gujarat Board (GSEB)',
                'Punjab Board' => 'Punjab Board (PSEB)',
                'Kerala Board' => 'Kerala Board (KBPE)',
                'Odisha Board' => 'Odisha Board (BSE Odisha)',
                'Telangana Board' => 'Telangana Board (TBSE)',
                'Himachal Pradesh Board' => 'Himachal Pradesh Board (HPBOSE)',
                'Jammu and Kashmir Board' => 'Jammu and Kashmir Board (JKBOSE)',
                'IGCSE' => 'Cambridge IGCSE',
                'IB-MYP' => 'IB (International Baccalaureate - MYP)',
                'Edexcel' => 'Edexcel (Pearson IGCSE)',
                'Madrasa Board' => 'Madrasa Board',
                'AISSCE' => 'Military Schools (AISSCE)',
                'Sainik School' => 'Sainik Schools (NCERT-based)'
            ];
        @endphp

        @foreach($boardOptions as $value => $label)
            <option value="{{ $value }}" {{ $selectedBoard == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Year of Completion <span class="required">*</span></label>
            <input type="number" id="tenthYear" name="tenthYear" min="1950" max="2099"
            value="{{ old('tenthYear', optional(json_decode($user->secondary_education))->year_of_completion ?? '') }}"  >
        </div>
        <div class="form-group">
            <label>Percentage/CGPA <span class="required">*</span></label>
            <input type="text" id="tenthScore" name="tenthScore"
            value="{{ old('tenthScore', optional(json_decode($user->secondary_education))->score ?? '') }}" >
        </div>
    </div>
</div>
    <!-- Higher Secondary Education (12th) -->
    <div class="education-section">
        <h5>Higher Secondary Education (12th Standard) <span class="required">*</span></h5>
        <div class="form-row">
            <div class="form-group">
                <label>Institution Name <span class="required">*</span></label>
                <input type="text" id="twelfthInstitution" name="twelfthInstitution" value="{{ old('twelfthInstitution', optional(json_decode($user->higher_secondary_education))->institution_name ?? '') }}" >
            </div>
            <div class="form-group">
    <label>Board/University <span class="required">*</span></label>
    <select id="twelfthBoard" name="twelfthBoard" required>
        <option value="">-- Select Board --</option>
        @php
            // Get the stored value from JSON or old input
            $selectedBoard = old('twelfthBoard', optional(json_decode($user->secondary_education))->board ?? '');
           
            // Define all board options
            $boardOptions = [
                'CBSE' => 'CBSE (Central Board of Secondary Education)',
                'ICSE' => 'ICSE (Indian Certificate of Secondary Education)',
                'NIOS' => 'NIOS (National Institute of Open Schooling)',
                'UP Board' => 'UP Board (Uttar Pradesh)',
                'Maharashtra Board' => 'Maharashtra State Board (MSBSHSE)',
                'Tamil Nadu Board' => 'Tamil Nadu State Board (TNBSE)',
                'Karnataka Board' => 'Karnataka Board (KSEEB)',
                'Andhra Pradesh Board' => 'Andhra Pradesh Board (BSEAP)',
                'West Bengal Board' => 'West Bengal Board (WBBSE)',
                'Bihar Board' => 'Bihar Board (BSEB)',
                'Rajasthan Board' => 'Rajasthan Board (RBSE)',
                'Gujarat Board' => 'Gujarat Board (GSEB)',
                'Punjab Board' => 'Punjab Board (PSEB)',
                'Kerala Board' => 'Kerala Board (KBPE)',
                'Odisha Board' => 'Odisha Board (BSE Odisha)',
                'Telangana Board' => 'Telangana Board (TBSE)',
                'Himachal Pradesh Board' => 'Himachal Pradesh Board (HPBOSE)',
                'Jammu and Kashmir Board' => 'Jammu and Kashmir Board (JKBOSE)',
                'IGCSE' => 'Cambridge IGCSE',
                'IB-MYP' => 'IB (International Baccalaureate - MYP)',
                'Edexcel' => 'Edexcel (Pearson IGCSE)',
                'Madrasa Board' => 'Madrasa Board',
                'AISSCE' => 'Military Schools (AISSCE)',
                'Sainik School' => 'Sainik Schools (NCERT-based)'
            ];
        @endphp

        @foreach($boardOptions as $value => $label)
            <option value="{{ $value }}" {{ $selectedBoard == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Year of Completion <span class="required">*</span></label>
                <input type="number" id="twelfthYear" name="twelfthYear" min="1950" max="2099"  value="{{ old('twelfthYear', optional(json_decode($user->higher_secondary_education))->year_of_completion ?? '') }}">
            </div>
            <div class="form-group">
                <label>Percentage/CGPA <span class="required">*</span></label>
                <input type="text" id="twelfthScore" name="twelfthScore" value="{{ old('twelfthScore', optional(json_decode($user->higher_secondary_education))->score ?? '') }}" >
            </div>
        </div>
        <div class="form-row">
    <div class="form-group">
        <label>Academic Stream <span class="required">*</span></label>
        <select id="twelfthStream" name="twelfthStream" required>
            @php
                // Get stored value from JSON or old input
                $selectedStream = old('twelfthStream', optional(json_decode($user->higher_secondary_education))->stream ?? '');
                $coreSubjectsValue = old('coreSubjects', optional(json_decode($user->higher_secondary_education))->core_subjects ?? '');
            @endphp
            <option value="">Select Academic Stream</option>
            <option value="Science" {{ $selectedStream == 'Science' ? 'selected' : '' }}>Science</option>
            <option value="Commerce" {{ $selectedStream == 'Commerce' ? 'selected' : '' }}>Commerce</option>
            <option value="Arts" {{ $selectedStream == 'Arts' ? 'selected' : '' }}>Arts</option>
        </select>
    </div>
    <div class="form-group" id="subjectsGroup" style="{{ $selectedStream == 'Science' ? '' : 'display:none;' }}">
        <label>Core Subjects</label>
        <input type="text" id="coreSubjects" name="coreSubjects"
               value="{{ $coreSubjectsValue }}"
               {{ $selectedStream == 'Science' ? 'required' : '' }}>
    </div>
</div>
    </div>
   
    <!-- Undergraduate Education -->
    <div class="education-section">
    <h5>Undergraduate Education <span class="required">*</span></h5>
    <div class="form-row">
        <div class="form-group">
            <label>Education Type <span class="required">*</span></label>
            <select id="ugType" name="ugType" required
                    data-json="{{ json_encode($user->undergraduate_education ? json_decode($user->undergraduate_education, true) : []) }}">
                <option value="">Select Type</option>
                @php
                    $selectedUgType = old('ugType', optional(json_decode($user->undergraduate_education))->education_type ?? '');
                    $ugOptions = [
                        'BE' => 'BE (Bachelor of Engineering (BE/BTech))',
                        'BSc' => 'BSc (Bachelor of Science (BSc))',
                        'BA' => 'BA (Bachelor of Arts (BA))',
                        'BCom' => 'BCom (Bachelor of Commerce (BCom))',
                        'BBA' => 'BBA (Bachelor of Business Administration (BBA))',
                        'BCA' => 'BCA (Bachelor of Computer Applications (BCA))',
                        'Diploma' => 'Diploma (Diploma)',
                        'Other' => 'Other (Other)',
                    ];
                @endphp
                @foreach($ugOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedUgType == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- BE Branch -->
    <div class="form-row" id="beBranchGroup" style="{{ $selectedUgType == 'BE' ? '' : 'display:none;' }}">
        <div class="form-group">
            <label>Engineering Branch <span class="required">*</span></label>
            <select id="beBranch" name="beBranch">
                <option value="">Select Type</option>
                @php
                    $selectedBranch = old('beBranch', optional(json_decode($user->undergraduate_education))->branch ?? '');
                    $branchOptions = [
                        'CSE' => 'CSE (Computer Science & Engineering)',
                        'ISE' => 'ISE (Information Science & Engineering)',
                        'ECE' => 'ECE (Electronics & Communication)',
                        'EEE' => 'EEE (Electrical & Electronics)',
                        'ME' => 'ME (Mechanical Engineering)',
                        'AIML' => 'AIML (Artificial Intelligence & Machine Learning)',
                        'CV' => 'CV (Civil Engineering)',
                        'Aero' => 'Aero (Aeronautical Engineering)',
                        'BT' => 'BT (Biotechnology)',
                        'IEM' => 'IEM (Industrial Engineering & Management)',
                        'TCE' => 'TCE (Telecommunication Engineering)',
                    ];
                @endphp
                @foreach($branchOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedBranch == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- BSc Specializations -->
    <div class="form-row" id="bscSpecializationGroup" style="{{ $selectedUgType == 'BSc' ? '' : 'display:none;' }}">
        <div class="form-group">
            <label>Science Specialization <span class="required">*</span></label>
            <select id="bscSpecialization" name="bscSpecialization">
            <option value="">Select Specialization</option>
                @php
                    $selectedBsc = old('bscSpecialization', optional(json_decode($user->undergraduate_education))->branch ?? '');
                    $bscOptions = [
                        'PCM' => 'PCM (Physics, Chemistry, Mathematics)',
                        'CBZ' => 'CBZ (Chemistry, Botany, Zoology)',
                        'PMCS' => 'PMCS (Physics, Mathematics, Computer Science)',
                        'EMCS' => 'EMCS (Economics, Mathematics, Computer Science)',
                        'Microbiology' => 'Microbiology (Microbiology, Chemistry, Zoology)',
                        'Biochemistry' => 'Biochemistry (Biochemistry, Chemistry, Zoology)',
                        ];
                @endphp
                @foreach($bscOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedBsc == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>


    <!-- BA Specializations -->
    <div class="form-row" id="baSpecializationGroup" style="{{ $selectedUgType == 'BA' ? '' : 'display:none;' }}">
        <div class="form-group">
            <label>Arts Specialization <span class="required">*</span></label>
            <select id="baSpecialization" name="baSpecialization">
            <option value="">Select Specialization</option>
                @php
                    $selectedBa = old('baSpecialization', optional(json_decode($user->undergraduate_education))->branch ?? '');
                    $baOptions = [
                        'HEP' => 'HEP (History, Economics, Political Science)',
                        'EPS' => 'EPS (Economics, Political Science, Sociology)',
                        'Psychology' => 'Psychology (Psychology, Sociology, Political Science)',
                        'English' => 'English (English, History, Political Science)',
                        'Journalism' => 'Journalism (Journalism, Political Science, Sociology)',
                        ];
                @endphp
                @foreach($baOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedBa == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
                    </div>
               

    <!-- Diploma -->
    <div class="form-row" id="diplomaFieldGroup" style="{{ $selectedUgType == 'Diploma' ? '' : 'display:none;' }}">
        <div class="form-group">
            <label>Diploma Field <span class="required">*</span></label>
            <select id="diplomaField" name="diplomaField">
            <option value="">Select Specialization</option>
                @php
                    $selectedDiploma = old('diplomaField', optional(json_decode($user->undergraduate_education))->branch ?? '');
                    $diplomaOptions = [
                        'Engineering' => 'Engineering (Polytechnic)',
                        'Computer' => 'Computer Applications',
                        'Management' => 'Management',
                        'Animation' => 'Animation (Animation & Multimedia)',
                        'Hotel' => 'Hotel (Hotel Management)',
                        'Fashion' => 'Fashion (Fashion Design)',
                        'Medical' => 'Medical (Medical Lab Technology)',
                        ];
                @endphp
                @foreach($diplomaOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedDiploma == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Other Course -->
    <div class="form-row" id="otherCourseGroup" style="{{ $selectedUgType == 'Other' ? '' : 'display:none;' }}">
        <div class="form-group">
            <label>Course Name <span class="required">*</span></label>
            <input type="text" id="otherCourse" name="otherCourse"
                   value="{{ old('otherCourse', optional(json_decode($user->undergraduate_education))->branch ?? '') }}">
        </div>
    </div>



<div class="form-row">
    <div class="form-group">
        <label>Institution Name <span class="required">*</span></label>
        <input type="text" id="ugInstitution" name="ugInstitution"
               value="{{ old('ugInstitution', optional(json_decode($user->undergraduate_education))->institution_name ?? '') }}"
               required>
    </div>
    <div class="form-group">
        <label>University/Board <span class="required">*</span></label>
        <select id="higherUGEducationBoard" name="higherUGEducationBoard" required>
            @php
                $selectedUniversity = old('higherUGEducationBoard', optional(json_decode($user->undergraduate_education))->university ?? '');
                $universityOptions = [
    // Indian Central Universities
    'DU' => 'DU (University of Delhi)',
    'JNU' => 'JNU (Jawaharlal Nehru University)',
    'BHU' => 'BHU (Banaras Hindu University)',
    'AMU' => 'AMU (Aligarh Muslim University)',
    'HCU' => 'HCU (University of Hyderabad)',
   
    // State Universities
    'Mumbai Uni' => 'Mumbai Uni (University of Mumbai)',
    'Pune Uni' => 'Pune Uni (Savitribai Phule Pune University)',
    'Calcutta Uni' => 'Calcutta Uni (University of Calcutta)',
    'Chennai Uni' => 'Chennai Uni (University of Madras)',
    'Bangalore Uni' => 'Bangalore Uni (Bangalore University)',
    'Panjab Uni' => 'Panjab Uni (Panjab University)',
    'Osmania Uni' => 'Osmania Uni (Osmania University)',
    'Gujarat Uni' => 'Gujarat Uni (Gujarat University)',
   
    // Technical Universities
    'VTU' => 'VTU (Visvesvaraya Technological University)',
    'Anna Uni' => 'Anna Uni (Anna University)',
    'JNTU' => 'JNTU (Jawaharlal Nehru Technological University)',
    'DTU' => 'DTU (Delhi Technological University)',
    'NIT' => 'NIT (National Institute of Technology)',
   
    // Premier Institutes
    'IIT' => 'IIT (Indian Institute of Technology)',
    'IIM' => 'IIM (Indian Institute of Management)',
    'AIIMS' => 'AIIMS (All India Institute of Medical Sciences)',
    'NLSIU' => 'NLSIU (National Law School of India University)',
    'TIFR' => 'TIFR (Tata Institute of Fundamental Research)',
   
    // Private Universities
    'BITS' => 'BITS (Birla Institute of Technology and Science)',
    'VIT' => 'VIT (Vellore Institute of Technology)',
    'SRM' => 'SRM (SRM Institute of Science and Technology)',
    'Manipal' => 'Manipal (Manipal Academy of Higher Education)',
    'Amity' => 'Amity (Amity University)',
   
    // Open Universities
    'IGNOU' => 'IGNOU (Indira Gandhi National Open University)',
    'BRAOU' => 'BRAOU (Dr. B.R. Ambedkar Open University)',
   
    // International Universities
    'Harvard' => 'Harvard (Harvard University)',
    'Stanford' => 'Stanford (Stanford University)',
    'MIT' => 'MIT (Massachusetts Institute of Technology)',
    'Oxford' => 'Oxford (University of Oxford)',
    'Cambridge' => 'Cambridge (University of Cambridge)',
   
    // Other Options
    'State Private Uni' => 'State Private Uni (State Private University)',
    'Other' => 'Other (Other University/Board)'
];
            @endphp
            <option value="">-- Select University/Board --</option>
            @foreach($universityOptions as $value => $label)
                <option value="{{ $value }}" {{ $selectedUniversity == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>
</div>
       
<div class="form-row">
    <div class="form-group">
        <label>Year of Passing <span class="required">*</span></label>
        <input type="number" id="ugYear" name="ugYear" min="1950" max="2099"
               value="{{ old('ugYear', optional(json_decode($user->undergraduate_education))->year_of_passing ?? '') }}" required>
    </div>
    <div class="form-group">
        <label>CGPA/Percentage <span class="required">*</span></label>
        <input type="text" id="ugScore" name="ugScore"
               value="{{ old('ugScore', optional(json_decode($user->undergraduate_education))->score ?? '') }}" required>
    </div>
</div>
        </div>
    <!-- Postgraduate Education (Optional) -->
    <div class="education-section">
    <h5>Postgraduate Education</h5>
    <div class="form-row">
        <div class="form-group">
            <label>Education Type</label>
            <select id="pgType" name="pgType"
        data-json="{{ json_encode($user->post_graduate_education ? json_decode($user->post_graduate_education, true) : []) }}">
        <option value="">Select Type</option>
    @php
    $pgData = optional(json_decode($user->post_graduate_education));
        $selectedPgType = old('pgType', optional(json_decode($user->post_graduate_education))->education_type ?? '');
        $pgOptions = [
                        'ME' => 'ME (Master of Engineering (ME/MTech))',
                        'MSc' => 'MSc (Master of Science)',
                        'MA' => 'MA (Bachelor of Arts (MA))',
                        'MCom' => 'MCom (Master of Commerce)',
                        'MBA' => 'MBA (Master of Business Administration)',
                        'MCA' => 'MCA (Master of Computer Applications)',
                        'PG Diploma' => 'PG Diploma (Postgraduate Diploma)',
                        'Other' => 'Other (Other)',
                    ];
    @endphp
    @foreach($pgOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedPgType == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
               
   
    <!-- ME/MTech Specializations -->
    <div class="form-row" id="mtechSpecializationGroup" style="display:none;">
        <div class="form-group">
            <label>Specialization</label>
            <select id="mtechSpecialization" name="mtechSpecialization">
            <option value="">Select Specialization</option>
                @php
                    $selectedMtech = old('mtechSpecialization', $pgData->specialization ?? '');
                    $mtechOptions = [
                        'CSE' => 'CSE (Computer Science)',
                        'Data Science' => 'Data Science',
                        'VLSI' => 'VLSI (VLSI Design)',
                        'Power Systems' => 'Power Systems',
                        'Thermal' => 'Thermal (Thermal Engineering)',
                        'Structural' => 'Structural(Structural Engineering)',
                        ];
                @endphp
               
                @foreach($mtechOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedMtech == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
   
    <!-- MBA Specializations -->
    <div class="form-row" id="mbaSpecializationGroup" style="display:none;">
        <div class="form-group">
            <label>MBA Specialization</label>
            <select id="mbaSpecialization" name="mbaSpecialization">
            <option value="">Select Specialization</option>
                @php
                    $selectedMba = old('mbaSpecialization', $pgData->specialization ?? '');
                    $mbaOptions = [
                        'Finance' => 'Finance',
                        'Marketing' => 'Marketing',
                        'HR' => 'HR (Human Resources)',
                        'Operations' => 'Operations',
                        'IT' => 'IT (Information Technology)',
                        'International' => 'International(International Business)',
                        ];
                @endphp
                @foreach($mbaOptions as $value => $label)
                    <option value="{{ $value }}" {{ $selectedMba == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

               
   
    <!-- Other PG Course Name -->
    <div class="form-row" id="otherPgCourseGroup" style="display:none;">
        <div class="form-group">
            <label>Course Name</label>
            <input type="text" id="otherPgCourse" name="otherPgCourse"
                   value="{{ old('otherPgCourse', $pgData->specialization ?? '') }}">
        </div>
    </div>
   
    <div class="form-row">
    <div class="form-group">
        <label>Institution Name <span class="required">*</span></label>
        <input type="text" id="pgInstitution" name="pgInstitution"
               value="{{ old('pgInstitution', optional(json_decode($user->post_graduate_education))->institution_name ?? '') }}" required>
    </div>
        <div class="form-group">
            <label>University/Board</label>
            <select id="higherPGEducationBoard" name="higherPGEducationBoard">
            @php
    $pgData = optional(json_decode($user->post_graduate_education));
    $selectedPgUniversity = old('higherPGEducationBoard', $pgData->university ?? '');
               
                $universityPGOptions = [
    // Indian Central Universities
    'DU' => 'DU (University of Delhi)',
    'JNU' => 'JNU (Jawaharlal Nehru University)',
    'BHU' => 'BHU (Banaras Hindu University)',
    'AMU' => 'AMU (Aligarh Muslim University)',
    'HCU' => 'HCU (University of Hyderabad)',
   
    // State Universities
    'Mumbai Uni' => 'Mumbai Uni (University of Mumbai)',
    'Pune Uni' => 'Pune Uni (Savitribai Phule Pune University)',
    'Calcutta Uni' => 'Calcutta Uni (University of Calcutta)',
    'Chennai Uni' => 'Chennai Uni (University of Madras)',
    'Bangalore Uni' => 'Bangalore Uni (Bangalore University)',
    'Panjab Uni' => 'Panjab Uni (Panjab University)',
    'Osmania Uni' => 'Osmania Uni (Osmania University)',
    'Gujarat Uni' => 'Gujarat Uni (Gujarat University)',
   
    // Technical Universities
    'VTU' => 'VTU (Visvesvaraya Technological University)',
    'Anna Uni' => 'Anna Uni (Anna University)',
    'JNTU' => 'JNTU (Jawaharlal Nehru Technological University)',
    'DTU' => 'DTU (Delhi Technological University)',
    'NIT' => 'NIT (National Institute of Technology)',
   
    // Premier Institutes
    'IIT' => 'IIT (Indian Institute of Technology)',
    'IIM' => 'IIM (Indian Institute of Management)',
    'AIIMS' => 'AIIMS (All India Institute of Medical Sciences)',
    'NLSIU' => 'NLSIU (National Law School of India University)',
    'TIFR' => 'TIFR (Tata Institute of Fundamental Research)',
   
    // Private Universities
    'BITS' => 'BITS (Birla Institute of Technology and Science)',
    'VIT' => 'VIT (Vellore Institute of Technology)',
    'SRM' => 'SRM (SRM Institute of Science and Technology)',
    'Manipal' => 'Manipal (Manipal Academy of Higher Education)',
    'Amity' => 'Amity (Amity University)',
   
    // Open Universities
    'IGNOU' => 'IGNOU (Indira Gandhi National Open University)',
    'BRAOU' => 'BRAOU (Dr. B.R. Ambedkar Open University)',
   
    // International Universities
    'Harvard' => 'Harvard (Harvard University)',
    'Stanford' => 'Stanford (Stanford University)',
    'MIT' => 'MIT (Massachusetts Institute of Technology)',
    'Oxford' => 'Oxford (University of Oxford)',
    'Cambridge' => 'Cambridge (University of Cambridge)',
   
    // Other Options
    'State Private Uni' => 'State Private Uni (State Private University)',
    'Other' => 'Other (Other University/Board)'
];
@endphp
            <option value="">-- Select University/Board --</option>
            @foreach($universityPGOptions as $value => $label)
                <option value="{{ $value }}" {{ $selectedPgUniversity == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        </div>
    </div>
   
    <div class="form-row">
        <div class="form-group">
            <label>Year of Passing</label>
            <input type="number" id="pgYear" name="pgYear" min="1950" max="2099"
                   value="{{ old('pgYear', $pgData->year_of_passing ?? '') }}">
        </div>
        <div class="form-group">
            <label>CGPA/Percentage</label>
            <input type="text" id="pgScore" name="pgScore"
                   value="{{ old('pgScore', $pgData->score ?? '') }}">
        </div>
    </div>
</div>

    <!-- Professional Experience Section -->
<div class="section-header">
    <h4>Professional Experience</h4>
</div>

<div class="experience-section">
    <div class="form-row">
        <div class="form-group">
            <label>Are you a fresher? <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="isFresher" value="yes" id="fresherYes" checked> Yes, I'm a fresher
                </label>
                <label class="radio-label">
                    <input type="radio" name="isFresher" value="no" id="fresherNo"> No, I have work experience
                </label>
            </div>
        </div>
    </div>

    <div id="experienceFields" style="display: none;">
        <div class="form-row">
            <div class="form-group">
                <label>Total Professional Experience <span class="required">*</span></label>
                <div class="exp-input-group">
                    <input type="number" id="totalYears" name="totalYears" min="0" max="50" placeholder="Years">
                    <span>Years</span>
                    <input type="number" id="totalMonths" name="totalMonths" min="0" max="11" placeholder="Months">
                    <span>Months</span>
                </div>
            </div>
        </div>
       
        <!-- Current/Most Recent Employment -->
        <div class="employment-section">
            <h5>Current/Most Recent Employment <span class="required">*</span></h5>
            <div class="form-row">
                <div class="form-group">
                    <label>Organization Name <span class="required">*</span></label>
                    <input type="text" id="currentCompany" name="currentCompany">
                </div>
                <div class="form-group">
                    <label>Designation/Role <span class="required">*</span></label>
                    <input type="text" id="currentDesignation" name="currentDesignation">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Employment Period <span class="required">*</span></label>
                    <div class="date-range-group">
                        <input type="date" id="currentJoiningDate" name="currentJoiningDate">
                        <span>to</span>
                        <input type="date" id="currentLeavingDate" name="currentLeavingDate">
                    </div>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Offer Letter/Appointment Letter</label>
                    <div class="file-upload-container">
                        <label for="currentOfferLetter" class="file-upload-btn">
                            <i class="fas fa-file-upload"></i> Upload Document
                        </label>
                        <span class="file-name" id="currentOfferLetterName">No file selected</span>
                        <input type="file" id="currentOfferLetter" name="currentOfferLetter" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="form-group">
                    <label>Experience/Relieving Letter</label>
                    <div class="file-upload-container">
                        <label for="currentExpLetter" class="file-upload-btn">
                            <i class="fas fa-file-upload"></i> Upload Document
                        </label>
                        <span class="file-name" id="currentExpLetterName">No file selected</span>
                        <input type="file" id="currentExpLetter" name="currentExpLetter" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
            </div>
        </div>
       
        <!-- Previous Employment -->
        <div id="previousEmploymentContainer">
            <div class="employment-section previous-employment">
                <h5>Previous Employment</h5>
                <div class="form-row">
                    <div class="form-group">
                        <label>Organization Name</label>
                        <input type="text" id="previousCompany1" name="previousCompany1">
                    </div>
                    <div class="form-group">
                        <label>Designation/Role</label>
                        <input type="text" id="previousDesignation1" name="previousDesignation1">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Employment Period</label>
                        <div class="date-range-group">
                            <input type="date" id="previousJoiningDate1" name="previousJoiningDate1">
                            <span>to</span>
                            <input type="date" id="previousLeavingDate1" name="previousLeavingDate1">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Offer Letter/Appointment Letter</label>
                        <div class="file-upload-container">
                            <label for="previousOfferLetter1" class="file-upload-btn">
                                <i class="fas fa-file-upload"></i> Upload Document
                            </label>
                            <span class="file-name" id="previousOfferLetter1Name">No file selected</span>
                            <input type="file" id="previousOfferLetter1" name="previousOfferLetter1" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Experience/Relieving Letter</label>
                        <div class="file-upload-container">
                            <label for="previousExpLetter1" class="file-upload-btn">
                                <i class="fas fa-file-upload"></i> Upload Document
                            </label>
                            <span class="file-name" id="previousExpLetter1Name">No file selected</span>
                            <input type="file" id="previousExpLetter1" name="previousExpLetter1" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                </div>
                <button type="button" class="remove-btn" onclick="removeEmployment(this)">
                    <i class="fas fa-trash"></i> Remove This Employment
                </button>
            </div>
          </div>
       
        <button type="button" class="add-more-btn" id="addPreviousEmployment">
            <i class="fas fa-plus"></i> Add Previous Employment
        </button>

     </div>
    <!-- Resume Upload -->
    <div class="form-row">
    <div class="form-group">
        <label>Upload Your Resume/CV <span class="required">*</span></label>
        <div class="file-upload-container">
            <label for="resumeUpload" class="file-upload-btn">
                <i class="fas fa-file-upload"></i> Choose File
            </label>
<input type="file" id="resumeUpload" name="resume_file" accept=".pdf,.doc,.docx">
            {{-- Display existing file name if present --}}
            @if (!empty($user->resume_file))
                <span class="compact-file-name" id="resumeUploadName">{{ $user->resume_file }}</span>
            @else
                <span class="compact-file-name" id="resumeUploadName">No file selected</span>
            @endif

            
        </div>
        <small class="file-hint">(PDF or MS Word format, max 5MB)</small>
    </div>
</div>

</div>
</div>


           <!-- Step 5: Health & Emergency -->
<div class="form-step" id="step5">
    <h3>Health & Emergency Information</h3>
   
    <div class="health-section">
        <div class="section-header">
            <h4>Health Information</h4>
        </div>
       
        <div class="form-row">
            <div class="form-group">
                <label>Blood Group</label>
                <select id="bloodGroup" name="bloodGroup" class="styled-select">
                    <option value="">-- Select Blood Group --</option>
                    <option value="A+"{{ old('bloodGroup', $user->blood_group) == 'A+' ? 'selected' : '' }}>A+</option>
                    <option value="A-"{{ old('bloodGroup', $user->blood_group) == 'A-' ? 'selected' : '' }}>A-</option>
                    <option value="B+"{{ old('bloodGroup', $user->blood_group) == 'B+' ? 'selected' : '' }}>B+</option>
                    <option value="B-"{{ old('bloodGroup', $user->blood_group) == 'B-' ? 'selected' : '' }}>B-</option>
                    <option value="AB+"{{ old('bloodGroup', $user->blood_group) == 'AB+' ? 'selected' : '' }}>AB+</option>
                    <option value="AB-"{{ old('bloodGroup', $user->blood_group) == 'AB-' ? 'selected' : '' }}>AB-</option>
                    <option value="O+"{{ old('bloodGroup', $user->blood_group) == 'O+' ? 'selected' : '' }}>O+</option>
                    <option value="O-"{{ old('bloodGroup', $user->blood_group) == 'O-' ? 'selected' : '' }}>O-</option>
                </select>
            </div>
            <div class="form-group">
                <label>Insurance Number (ESI)</label>
                <input type="" id="esi_number" name="esi_number" value="{{ old('esi_number', auth()->user()->esi_number) }}" readonly>
            </div>
        </div>
       
        <div class="form-row">
            <div class="form-group full-width">
                <label>Any known medical conditions</label>
                <textarea id="medicalConditions" name="medicalConditions" rows="3" placeholder="List any medical conditions, allergies, or special needs">{{ old('medical_condition', $user->medical_condition) }}</textarea>
            </div>
        </div>
    </div>
   
    <div class="emergency-section">
        <div class="section-header">
            <h4>Emergency Contact Information</h4>
        </div>
       
        <div class="form-row">
            <div class="form-group">
                <label>Emergency Contact Name <span class="required">*</span></label>
                <input type="text" id="emergencyContactName" name="emergencyContactName" value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}" >
            </div>
            <div class="form-group">
                <label>Relationship <span class="required">*</span></label>
                <select id="emergencyContactRelationship" name="emergencyContactRelationship" class="styled-select" required>
                    <option value="">-- Select Relationship --</option>
                    <option value="Parent"{{ old('emergencyContactRelationship', $user->emergency_contact_relationship) == 'Parent' ? 'selected' : '' }}>Parent</option>
                    <option value="Spouse"{{ old('emergencyContactRelationship', $user->emergency_contact_relationship) == 'Spouse' ? 'selected' : '' }}>Spouse</option>
                    <option value="Sibling"{{ old('emergencyContactRelationship', $user->emergency_contact_relationship) == 'Sibling' ? 'selected' : '' }}>Sibling</option>
                    <option value="Friend"{{ old('emergencyContactRelationship', $user->emergency_contact_relationship) == 'Friend' ? 'selected' : '' }}>Friend</option>
                    <option value="Relative"{{ old('emergencyContactRelationship', $user->emergency_contact_relationship) == 'Relative' ? 'selected' : '' }}>Relative</option>
                    <option value="Other"{{ old('emergencyContactRelationship', $user->emergency_contact_relationship) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Emergency Contact Number <span class="required">*</span></label>
                <input type="tel" id="emergencyContactNumber" name="emergencyContactNumber" value="{{ old('emergency_contact_number', $user->emergency_contact_number) }}" >
            </div>
        </div>
<!--        
        <div class="form-row">
           
            <div class="form-group">
                <label>Alternate Contact Number</label>
                <input type="tel" id="alternateContactNumber" name="alternateContactNumber">
            </div>
        </div> -->
    </div>
</div>


            <!-- Step 6: Review and Submit -->
<!-- Step 6: Review and Submit -->
<div class="form-step" id="step6">
    <h3 class="review-title">Review Your Information</h3>
   
    <!-- Photo Review -->
    <div class="photo-review-container">
        <div class="photo-preview" id="reviewPhotoPreview">
            <i class="fas fa-user"></i>
        </div>
    </div>
   
    <div class="review-sections-container">
        <!-- Personal Information Summary -->
        <div class="review-section">
            <div class="section-header">
                <i class="fas fa-user-tie"></i>
                <h4>Personal Information</h4>
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Employee ID:</span>
                        <span class="info-value" id="reviewEmployeeId"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Full Name:</span>
                        <span class="info-value" id="reviewFullName"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Gender:</span>
                        <span class="info-value" id="reviewGender"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date of Birth:</span>
                        <span class="info-value" id="reviewDob"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Marital Status:</span>
                        <span class="info-value" id="reviewMaritalStatus"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nationality:</span>
                        <span class="info-value" id="reviewNationality"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Father's/Mother's Name:</span>
                        <span class="info-value" id="reviewParentName"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information Summary -->
        <div class="review-section">
            <div class="section-header">
                <i class="fas fa-address-book"></i>
                <h4>Contact Information</h4>
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Mobile Number:</span>
                        <span class="info-value" id="reviewMobileNumber"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Alternate Phone:</span>
                        <span class="info-value" id="reviewAlternatePhone"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email Address:</span>
                        <span class="info-value" id="reviewEmail"></span>
                    </div>
                    <div class="info-item full-width">
                        <span class="info-label">Present Address:</span>
                        <span class="info-value" id="reviewPresentAddress"></span>
                    </div>
                    <div class="info-item full-width">
                        <span class="info-label">Permanent Address:</span>
                        <span class="info-value" id="reviewPermanentAddress"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Identification & Documents Summary -->
        <div class="review-section">
            <div class="section-header">
                <i class="fas fa-id-card"></i>
                <h4>Identification & Documents</h4>
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">PAN Number:</span>
                        <span class="info-value" id="reviewPanNumber"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">PAN File:</span>
                        <span class="info-value" id="reviewPanFile"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Aadhaar Number:</span>
                        <span class="info-value" id="reviewAadhaarNumber"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Aadhaar File:</span>
                        <span class="info-value" id="reviewAadhaarFile"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Passport Number:</span>
                        <span class="info-value" id="reviewPassportNumber"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Passport File:</span>
                        <span class="info-value" id="reviewPassportFile"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Driving License:</span>
                        <span class="info-value" id="reviewDrivingLicense"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">License File:</span>
                        <span class="info-value" id="reviewLicenseFile"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Voter ID:</span>
                        <span class="info-value" id="reviewVoterId"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Voter ID File:</span>
                        <span class="info-value" id="reviewVoterFile"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Education Background -->
        <div class="review-section">
            <div class="section-header">
                <i class="fas fa-graduation-cap"></i>
                <h4>Education Background</h4>
            </div>
            <div class="section-content">
                <!-- Secondary Education -->
                <div class="subsection">
                    <h5 class="subsection-title">
                        <i class="fas fa-school"></i>
                        Secondary Education (10th)
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Institution:</span>
                            <span class="info-value" id="review-tenthInstitution" ></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Board/University:</span>
                            <span class="info-value" id="review-tenthBoard"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Year of Completion:</span>
                            <span class="info-value" id="review-tenthYear"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Percentage/CGPA:</span>
                            <span class="info-value" id="review-tenthScore"></span>
                        </div>
                    </div>
                </div>

                <!-- Higher Secondary Education -->
                <div class="subsection">
                    <h5 class="subsection-title">
                        <i class="fas fa-university"></i>
                        Higher Secondary Education (12th)
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Institution:</span>
                            <span class="info-value" id="review-twelfthInstitution"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Board/University:</span>
                            <span class="info-value" id="review-twelfthBoard"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Year of Completion:</span>
                            <span class="info-value" id="review-twelfthYear"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Percentage/CGPA:</span>
                            <span class="info-value" id="review-twelfthScore"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Academic Stream:</span>
                            <span class="info-value" id="review-twelfthStream"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Core Subjects:</span>
                            <span class="info-value" id="review-coreSubjects"></span>
                        </div>
                    </div>
                </div>

                <!-- Undergraduate Education -->
                <div class="subsection">
                    <h5 class="subsection-title">
                        <i class="fas fa-user-graduate"></i>
                        Undergraduate Education
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Education Type:</span>
                            <span class="info-value" id="review-ugType"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Branch/Specialization:</span>
                            <span class="info-value" id="review-ugSpecialization"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Institution:</span>
                            <span class="info-value" id="review-ugInstitution"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">University:</span>
                            <span class="info-value" id="review-ugUniversity"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Year of Passing:</span>
                            <span class="info-value" id="review-ugYear"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">CGPA/Percentage:</span>
                            <span class="info-value" id="review-ugScore"></span>
                        </div>
                    </div>
                </div>

                <!-- Postgraduate Education -->
                <div class="subsection">
                    <h5 class="subsection-title">
                        <i class="fas fa-user-graduate"></i>
                        Postgraduate Education
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Education Type:</span>
                            <span class="info-value" id="review-pgType"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Specialization:</span>
                            <span class="info-value" id="review-pgSpecialization"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Institution:</span>
                            <span class="info-value" id="review-pgInstitution"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">University:</span>
                            <span class="info-value" id="review-pgUniversity"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Year of Passing:</span>
                            <span class="info-value" id="review-pgYear"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">CGPA/Percentage:</span>
                            <span class="info-value" id="review-pgScore"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Professional Experience -->
        <div class="review-section">
            <div class="section-header">
                <i class="fas fa-briefcase"></i>
                <h4>Professional Experience</h4>
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Fresher:</span>
                        <span class="info-value" id="review-isFresher"></span>
                    </div>
                </div>

                <div id="review-experienceFields" style="display:none;">
                    <div class="subsection">
                        <h5 class="subsection-title">
                            <i class="fas fa-building"></i>
                            Current Employment
                        </h5>
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label">Total Experience:</span>
                                <span class="info-value" id="review-totalExperience"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Company:</span>
                                <span class="info-value" id="review-currentCompany"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Designation:</span>
                                <span class="info-value" id="review-currentDesignation"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Employment Period:</span>
                                <span class="info-value" id="review-currentEmploymentPeriod"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Previous Employments -->
                    <div id="review-previousEmployments"></div>
                </div>

                <!-- Resume Upload -->
                <div class="subsection">
                    <h5 class="subsection-title">
                        <i class="fas fa-file-alt"></i>
                        Resume/CV
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Uploaded File:</span>
                            <span class="info-value" id="review-resumeUploadName"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Health & Emergency Information -->
        <div class="review-section">
            <div class="section-header">
                <i class="fas fa-heartbeat"></i>
                <h4>Health & Emergency Information</h4>
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Blood Group:</span>
                        <span class="info-value" id="reviewBloodGroup"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Insurance Number (ESI):</span>
                        <span class="info-value" id="reviewEsiNumber"></span>
                    </div>
                    <div class="info-item full-width">
                        <span class="info-label">Medical Conditions:</span>
                        <span class="info-value" id="reviewMedicalConditions"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Emergency Contact:</span>
                        <span class="info-value" id="reviewEmergencyContactName"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Relationship:</span>
                        <span class="info-value" id="reviewEmergencyContactRelationship"></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Emergency Number:</span>
                        <span class="info-value" id="reviewEmergencyContactNumber"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="submit-section">
        <button type="submit" id="submitBtn" class="submit-button">
            <i class="fas fa-paper-plane"></i> Submit Profile
        </button>
    </div>
</div>

        <!-- Navigation Buttons -->
        <div class="navigation-buttons">
                <button type="button" id="prevBtn" onclick="prevStep()">
                    <i class="fas fa-arrow-left"></i> Previous
                </button>
                <button type="button" id="nextBtn" class="abhi" onclick="nextStep()">
    Next <i class="fas abhi fa-arrow-right"></i>
</button>
            </div>
    </div>
</div>          
        </form>
    </div>
    <script>
        // Fresher/Experience Toggle
document.querySelectorAll('input[name="isFresher"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const experienceFields = document.getElementById('experienceFields');
        if (this.value === 'no') {
            experienceFields.style.display = 'block';
            // Make required fields actually required
            document.getElementById('totalYears').required = true;
            document.getElementById('totalMonths').required = true;
            document.getElementById('currentCompany').required = true;
            document.getElementById('currentDesignation').required = true;
            document.getElementById('currentJoiningDate').required = true;
        } else {
            experienceFields.style.display = 'none';
            // Remove required attribute for freshers
            document.getElementById('totalYears').required = false;
            document.getElementById('totalMonths').required = false;
            document.getElementById('currentCompany').required = false;
            document.getElementById('currentDesignation').required = false;
            document.getElementById('currentJoiningDate').required = false;
        }
    });
});

// Initialize the form (default to fresher)
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('experienceFields').style.display = 'none';
});

// Keep all other existing JavaScript functions
// (removeEmployment, file upload handlers, etc.)
// JavaScript to update file names when selected
// File upload handlers for all document types
document.querySelectorAll('input[type="file"]').forEach(input => {
    const fileNameElement = document.getElementById(input.id + 'Name');
   
    input.addEventListener('change', function() {
        if (this.files.length > 0) {
            fileNameElement.textContent = this.files[0].name;
            fileNameElement.style.color = '#2e7d32';
            fileNameElement.style.fontWeight = '500';
           
            // Update the review section immediately if we're on that step
            if (currentStep === totalSteps) {
                updateReviewSection();
            }
        } else {
            fileNameElement.textContent = 'No file selected';
            fileNameElement.style.color = '#6b7280';
            fileNameElement.style.fontWeight = 'normal';
        }
    });
});
 
document.addEventListener('DOMContentLoaded', function() {
    const welcomeAlert = document.getElementById('welcomeAlert');
    const continueButton = document.getElementById('continueButton');
    const closeButton = document.getElementById('closeButton');
   
    // Show welcome alert
    welcomeAlert.style.display = 'flex';
   
    continueButton.addEventListener('click', function() {
        welcomeAlert.style.display = 'none';
        // Add your profile page redirection logic here
    });
   
    closeButton.addEventListener('click', function() {
        welcomeAlert.style.display = 'none';
        // Add any logout or back navigation logic here
    });
});

        document.addEventListener('DOMContentLoaded', function() {
            // Show welcome alert on page load (simulating after login)
            const welcomeAlert = document.getElementById('welcomeAlert');
            const continueButton = document.getElementById('continueButton');
            const employeeProfile = document.getElementById('employee-profile');
           
            // In a real app, you would show this after successful login
            // For demo, we're showing it immediately
            welcomeAlert.style.display = 'flex';
           
            continueButton.addEventListener('click', function() {
                // Fade out the welcome alert
                welcomeAlert.style.animation = 'fadeIn 0.5s reverse forwards';
               
                // After fade out completes, show the profile
                setTimeout(function() {
                    welcomeAlert.style.display = 'none';
                    employeeProfile.style.display = 'block';
                   
                    // Optional: Scroll to top of profile
                    window.scrollTo(0, 0);
                }, 500);
            });
        });
        function populateReviewSection() {
    // Personal Information
    document.getElementById("reviewEmployeeId").textContent = document.getElementById("employee_id").value.trim() || "N/A";
    document.getElementById("reviewFullName").textContent = document.getElementById("full_name").value.trim() || "N/A";
    document.getElementById("reviewGender").textContent = document.getElementById("gender").value || "N/A";
    document.getElementById("reviewDob").textContent = document.getElementById("dob").value || "N/A";
    document.getElementById("reviewMaritalStatus").textContent = document.getElementById("maritalStatus").value || "N/A";
    document.getElementById("reviewNationality").textContent = document.getElementById("country").value.trim() || "N/A";
    document.getElementById("reviewParentName").textContent = document.getElementById("parentName").value.trim() || "N/A";

    // Contact Info
    document.getElementById("reviewMobileNumber").textContent = document.getElementById("mobileNumber").value.trim() || "N/A";
    document.getElementById("reviewAlternatePhone").textContent = document.getElementById("alternatePhone").value.trim() || "N/A";
    document.getElementById("reviewEmail").textContent = document.getElementById("email").value.trim() || "N/A";
    document.getElementById("reviewPresentAddress").textContent = document.getElementById("presentAddress").value.trim() || "N/A";
    document.getElementById("reviewPermanentAddress").textContent = document.getElementById("permanentAddress").value.trim() || "N/A";

    // Identification & Documents
    document.getElementById("reviewPanNumber").textContent = document.getElementById("panNumber").value.trim() || "N/A";
    document.getElementById("reviewAadhaarNumber").textContent = document.getElementById("aadhaarNumber").value.trim() || "N/A";
    document.getElementById("reviewPassportNumber").textContent = document.getElementById("passportNumber").value.trim() || "N/A";
    document.getElementById("reviewDrivingLicense").textContent = document.getElementById("drivingLicense").value.trim() || "N/A";
    document.getElementById("reviewVoterId").textContent = document.getElementById("voterId").value.trim() || "N/A";

    // Files
    document.getElementById("reviewPanFile").textContent = panFile ? panFile.name : "Not uploaded";
    document.getElementById("reviewAadhaarFile").textContent = aadhaarFile ? aadhaarFile.name : "Not uploaded";
    document.getElementById("reviewPassportFile").textContent = passportFile ? passportFile.name : "Not uploaded";
    document.getElementById("reviewLicenseFile").textContent = licenseFile ? licenseFile.name : "Not uploaded";
    document.getElementById("reviewVoterFile").textContent = voterIdFile ? voterIdFile.name : "Not uploaded";

    // Academic Info
    document.getElementById('review-tenthInstitution').textContent = document.getElementById('tenthInstitution').value || 'N/A';
    document.getElementById('review-tenthBoard').textContent = document.getElementById('tenthBoard').value || 'N/A';
    document.getElementById('review-tenthYear').textContent = document.getElementById('tenthYear').value || 'N/A';
    document.getElementById('review-tenthScore').textContent = document.getElementById('tenthScore').value || 'N/A';

    document.getElementById('review-twelfthInstitution').textContent = document.getElementById('twelfthInstitution').value || 'N/A';
    document.getElementById('review-twelfthBoard').textContent = document.getElementById('twelfthBoard').value || 'N/A';
    document.getElementById('review-twelfthYear').textContent = document.getElementById('twelfthYear').value || 'N/A';
    document.getElementById('review-twelfthScore').textContent = document.getElementById('twelfthScore').value || 'N/A';
    document.getElementById('review-twelfthStream').textContent = document.getElementById('twelfthStream').value || 'N/A';
    document.getElementById('review-coreSubjects').textContent = document.getElementById('coreSubjects').value || 'N/A';

    document.getElementById('review-ugType').textContent = document.getElementById('ugType').value || 'N/A';
    const ugSpecializationField = [
        document.querySelector('#beBranch option:checked')?.text ||
        document.querySelector('#bscSpecialization option:checked')?.text ||
        document.querySelector('#baSpecialization option:checked')?.text ||
        document.querySelector('#diplomaField option:checked')?.text ||
        document.getElementById('otherCourse').value
    ].find(Boolean) || 'N/A';
    document.getElementById('review-ugSpecialization').textContent = ugSpecializationField;

    document.getElementById('review-ugInstitution').textContent = document.getElementById('ugInstitution').value || 'N/A';
    document.getElementById('review-ugUniversity').textContent = document.getElementById('higherUGEducationBoard').value || 'N/A';
    document.getElementById('review-ugYear').textContent = document.getElementById('ugYear').value || 'N/A';
    document.getElementById('review-ugScore').textContent = document.getElementById('ugScore').value || 'N/A';

    document.getElementById('review-pgType').textContent = document.getElementById('pgType').value || 'N/A';
    const pgSpecializationField = [
        document.querySelector('#mtechSpecialization option:checked')?.text ||
        document.querySelector('#mbaSpecialization option:checked')?.text ||
        document.getElementById('otherPgCourse').value
    ].find(Boolean) || 'N/A';
    document.getElementById('review-pgSpecialization').textContent = pgSpecializationField;

    document.getElementById('review-pgInstitution').textContent = document.getElementById('pgInstitution').value || 'N/A';
    document.getElementById('review-pgUniversity').textContent = document.getElementById('pgUniversity').value || 'N/A';
    document.getElementById('review-pgYear').textContent = document.getElementById('pgYear').value || 'N/A';
    document.getElementById('review-pgScore').textContent = document.getElementById('pgScore').value || 'N/A';

    // Experience Info
    const isFresher = document.querySelector('input[name="isFresher"]:checked')?.value;
    document.getElementById('review-isFresher').textContent = isFresher ? isFresher.charAt(0).toUpperCase() + isFresher.slice(1) : 'No';

    if (isFresher === 'no') {
        document.getElementById('review-experienceFields').style.display = 'block';
        document.getElementById('review-totalExperience').textContent = `${document.getElementById('totalYears').value || '0'} years, ${document.getElementById('totalMonths').value || '0'} months`;
        document.getElementById('review-currentCompany').textContent = document.getElementById('currentCompany').value || 'N/A';
        document.getElementById('review-currentDesignation').textContent = document.getElementById('currentDesignation').value || 'N/A';
        document.getElementById('review-currentEmploymentPeriod').textContent = `${document.getElementById('currentJoiningDate').value || '---'} to ${document.getElementById('currentLeavingDate').value || 'Present'}`;
    }

    // Previous Employments
    const previousEmployments = document.querySelectorAll('.previous-employment');
    const container = document.getElementById('review-previousEmployments');
    container.innerHTML = '';
    previousEmployments.forEach((emp, index) => {
        const company = emp.querySelector(`#previousCompany${index + 1}`).value || 'N/A';
        const designation = emp.querySelector(`#previousDesignation${index + 1}`).value || 'N/A';
        const joinDate = emp.querySelector(`#previousJoiningDate${index + 1}`).value || '---';
        const leaveDate = emp.querySelector(`#previousLeavingDate${index + 1}`).value || '---';

        const html = `
            <div class="subsection">
                <h5 class="subsection-title">
                    <i class="fas fa-building"></i>
                    Previous Employment #${index + 1}
                </h5>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Organization:</span>
                        <span class="info-value">${company}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Role:</span>
                        <span class="info-value">${designation}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Duration:</span>
                        <span class="info-value">${joinDate} to ${leaveDate}</span>
                    </div>
                </div>
            </div>`;
        container.innerHTML += html;
    });

    document.getElementById('review-resumeUploadName').textContent = document.getElementById('resumeUploadName').textContent || 'N/A';

    // Health & Emergency Info
    document.getElementById("reviewBloodGroup").textContent = document.getElementById("bloodGroup").value || "N/A";
    document.getElementById("reviewEsiNumber").textContent = document.getElementById("esi_number").value || "N/A";
    document.getElementById("reviewMedicalConditions").textContent = document.getElementById("medicalConditions").value.trim() || "N/A";
    document.getElementById("reviewEmergencyContactName").textContent = document.getElementById("emergencyContactName").value.trim() || "N/A";
    document.getElementById("reviewEmergencyContactRelationship").textContent = document.getElementById("emergencyContactRelationship").value.trim() || "N/A";
    document.getElementById("reviewEmergencyContactNumber").textContent = document.getElementById("emergencyContactNumber").value.trim() || "N/A";
}

        // 12th Stream Subjects Visibility
document.getElementById('twelfthStream').addEventListener('change', function() {
    const subjectsGroup = document.getElementById('subjectsGroup');
    if (this.value) {
        subjectsGroup.style.display = 'block';
    } else {
        subjectsGroup.style.display = 'none';
    }
});

// Undergraduate Type Handling
document.getElementById('ugType').addEventListener('change', function() {
    // Hide all groups first
    document.getElementById('beBranchGroup').style.display = 'none';
    document.getElementById('bscSpecializationGroup').style.display = 'none';
    document.getElementById('baSpecializationGroup').style.display = 'none';
    document.getElementById('diplomaFieldGroup').style.display = 'none';
    document.getElementById('otherCourseGroup').style.display = 'none';
   
    // Show relevant group based on selection
    switch(this.value) {
        case 'BE':
            document.getElementById('beBranchGroup').style.display = 'flex';
            break;
        case 'BSc':
            document.getElementById('bscSpecializationGroup').style.display = 'flex';
            break;
        case 'BA':
            document.getElementById('baSpecializationGroup').style.display = 'flex';
            break;
        case 'Diploma':
            document.getElementById('diplomaFieldGroup').style.display = 'flex';
            break;
        case 'Other':
            document.getElementById('otherCourseGroup').style.display = 'flex';
            break;
    }
});

// // Postgraduate Type Handling
document.getElementById('pgType').addEventListener('change', function() {
    // Hide all groups first
    document.getElementById('mtechSpecializationGroup').style.display = 'none';
    document.getElementById('mbaSpecializationGroup').style.display = 'none';
    document.getElementById('otherPgCourseGroup').style.display = 'none';
   
    // Show relevant group based on selection
    switch(this.value) {
        case 'ME':
            document.getElementById('mtechSpecializationGroup').style.display = 'flex';
            break;
        case 'MBA':
            document.getElementById('mbaSpecializationGroup').style.display = 'flex';
            break;
        case 'Other':
            document.getElementById('otherPgCourseGroup').style.display = 'flex';
            break;
    }
});

// Currently Working Checkbox
document.getElementById('currentPresent').addEventListener('change', function() {
    const leavingDate = document.getElementById('currentLeavingDate');
    if (this.checked) {
        leavingDate.disabled = true;
        leavingDate.value = '';
    } else {
        leavingDate.disabled = false;
    }
});

// File Upload Handling
document.querySelectorAll('input[type="file"]').forEach(input => {
    const fileNameElement = document.getElementById(input.id + 'Name');
   
    input.addEventListener('change', function() {
        if (this.files.length > 0) {
            fileNameElement.textContent = this.files[0].name;
            fileNameElement.style.color = '#166534';
        } else {
            fileNameElement.textContent = 'No file selected';
            fileNameElement.style.color = '#64748b';
        }
    });
});

// Add More Previous Employment
let employmentCount = 1;
document.getElementById('addPreviousEmployment').addEventListener('click', function() {
    employmentCount++;
    const newEmployment = document.createElement('div');
    newEmployment.className = 'employment-section previous-employment';
    newEmployment.innerHTML = `
        <h5>Previous Employment</h5>
        <div class="form-row">
            <div class="form-group">
                <label>Organization Name</label>
                <input type="text" id="previousCompany${employmentCount}" name="previousCompany${employmentCount}">
            </div>
            <div class="form-group">
                <label>Designation/Role</label>
                <input type="text" id="previousDesignation${employmentCount}" name="previousDesignation${employmentCount}">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Employment Period</label>
                <div class="date-range-group">
                    <input type="date" id="previousJoiningDate${employmentCount}" name="previousJoiningDate${employmentCount}">
                    <span>to</span>
                    <input type="date" id="previousLeavingDate${employmentCount}" name="previousLeavingDate${employmentCount}">
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Offer Letter/Appointment Letter</label>
                <div class="file-upload-container">
                    <label for="previousOfferLetter${employmentCount}" class="file-upload-btn">
                        <i class="fas fa-file-upload"></i> Upload Document
                    </label>
                    <span class="file-name" id="previousOfferLetter${employmentCount}Name">No file selected</span>
                    <input type="file" id="previousOfferLetter${employmentCount}" name="previousOfferLetter${employmentCount}" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
            <div class="form-group">
                <label>Experience/Relieving Letter</label>
                <div class="file-upload-container">
                    <label for="previousExpLetter${employmentCount}" class="file-upload-btn">
                        <i class="fas fa-file-upload"></i> Upload Document
                    </label>
                    <span class="file-name" id="previousExpLetter${employmentCount}Name">No file selected</span>
                    <input type="file" id="previousExpLetter${employmentCount}" name="previousExpLetter${employmentCount}" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
        </div>
        <button type="button" class="remove-btn" onclick="removeEmployment(this)">
            <i class="fas fa-trash"></i> Remove This Employment
        </button>
    `;
   
    document.getElementById('previousEmploymentContainer').appendChild(newEmployment);
   
    // Add event listeners for new file inputs
    document.getElementById(`previousOfferLetter${employmentCount}`).addEventListener('change', function() {
        const fileNameElement = document.getElementById(`previousOfferLetter${employmentCount}Name`);
        if (this.files.length > 0) {
            fileNameElement.textContent = this.files[0].name;
            fileNameElement.style.color = '#166534';
        } else {
            fileNameElement.textContent = 'No file selected';
            fileNameElement.style.color = '#64748b';
        }
    });
   
    document.getElementById(`previousExpLetter${employmentCount}`).addEventListener('change', function() {
        const fileNameElement = document.getElementById(`previousExpLetter${employmentCount}Name`);
        if (this.files.length > 0) {
            fileNameElement.textContent = this.files[0].name;
            fileNameElement.style.color = '#166534';
        } else {
            fileNameElement.textContent = 'No file selected';
            fileNameElement.style.color = '#64748b';
        }
    });
});

// Remove Employment
function removeEmployment(button) {
    button.parentNode.remove();
}
document.addEventListener('DOMContentLoaded', function () {
    const isFresher = document.getElementById('reviewIsFresher').innerText.trim().toLowerCase();
    const experienceSection = document.getElementById('reviewExperienceSection');

    if (isFresher === 'no' || isFresher === 'false') {
        // Show experience section if not a fresher
        experienceSection.style.display = 'block';
    } else {
        // Hide experience section if fresher
        experienceSection.style.display = 'none';
    }
});
</script>

    <!-- JavaScript -->
    <script>
//         document.getElementById('nextBtn').addEventListener('click', function (e) {
//     e.preventDefault();
//     nextStep();
// });
        let currentStep = 1;
        const totalSteps = 6;
        let employeePhoto = null;
        let resumeFile = null;
        let panFile = null;
        let aadhaarFile = null;
        let passportFile = null;
        let licenseFile = null;
        let voterIdFile = null;

        function updateProgressBar() {
    const progressPercentage = (currentStep - 1) / (totalSteps - 1);
    document.documentElement.style.setProperty('--progress', progressPercentage);
}

function showStep(step) {
    currentStep = step;

    console.log("Navigated to Step:", step); // 🔍 Debug log

    // Hide all steps
    document.querySelectorAll(".form-step").forEach(stepEl => {
        stepEl.classList.remove("active");
    });

    // Show current step
    document.getElementById(`step${step}`).classList.add("active");

    // Update progress steps
    document.querySelectorAll(".step").forEach((stepElement, index) => {
        if (index + 1 < step) {
            stepElement.classList.remove("active");
            stepElement.classList.add("completed");
        } else if (index + 1 === step) {
            stepElement.classList.add("active");
            stepElement.classList.remove("completed");
        } else {
            stepElement.classList.remove("active", "completed");
        }
    });

    // Update navigation buttons
    document.getElementById("prevBtn").style.display = step === 1 ? "none" : "block";
    document.getElementById("nextBtn").style.display = step === totalSteps ? "none" : "block";
    document.getElementById("submitBtn").style.display = step === totalSteps ? "block" : "none";
    document.getElementById("printBtn").style.display = step === totalSteps ? "block" : "none";

    // Update progress bar
    updateProgressBar();
}
function nextStep() {
    if (currentStep < totalSteps) {
        // Validate current step fields
        if (!validateCurrentStep()) {
            return; // Stop if validation fails
        }

        const userId = $('input[name="id"]').val();
        if (!userId) {
            alert('User ID is missing!');
            return;
        }

        const formDataToSend = new FormData(document.getElementById('employeeProfileForm'));

        // Append additional fields
        formDataToSend.append('personalInfo.dob', document.getElementById("dob").value);
        formDataToSend.append('personalInfo.maritalStatus', document.getElementById("maritalStatus").value);
        formDataToSend.append('personalInfo.nationality', document.getElementById("country").value.trim());
        formDataToSend.append('personalInfo.parentName', document.getElementById("parentName").value.trim());

        // Append files
        const fileInputs = {
            'profile_picture': 'photoInput',
            'resume_file': 'resumeInput',
            'pan_card_file':'panInput',
            'aadhaar_file':'aadhaarInput',
            'passport_file':'passportInput',
            'license_file':'licenseInput',
            'voter_file':'voterInput',
        };

        for (const [key, inputId] of Object.entries(fileInputs)) {
            const fileInput = document.getElementById(inputId);
            if (fileInput && fileInput.files[0]) {
                formDataToSend.append(key, fileInput.files[0]);
            }
        }

        // Optional: Log FormData
        for (let [key, value] of formDataToSend.entries()) {
            console.log(`${key}:`, value);
        }

        // Perform AJAX request
        $.ajax({
            url: '/userleave/employeeprofile/' + userId,
            method: 'POST',
            data: formDataToSend,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                console.log("Server Response:", response);

                // ✅ Show success message
                alert("Profile updated successfully!");

                // ✅ Only move to next step after successful save
                currentStep++;
                showStep(currentStep);

                // Update review section if reached last step
                if (currentStep === totalSteps) {
                    updateReviewSection();
                }
            },
            error: function (xhr) {
                console.error("AJAX Error:", xhr.responseText);
                alert("Failed to update profile. Please try again.");
            }
        });
    }
}
        function prevStep() {
            if (currentStep > 1) {
                // currentStep--;
                showStep(currentStep - 1);
            }
        }

        function validateCurrentStep() {
    const requiredInputs = document.querySelectorAll(`#step${currentStep} [required]`);
    let isValid = true;

    requiredInputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = "#dc3545"; // Highlight missing fields
            isValid = false;
        } else {
            input.style.borderColor = "#ddd"; // Reset border color
        }
    });

    if (!isValid) {
        alert("Please fill in all required fields before proceeding.");
        console.log("Validation failed for step:", currentStep);
    }

    return isValid;
}

        function validateForm() {
            // Validate all required fields in the form
            let isValid = true;
            const requiredInputs = document.querySelectorAll("[required]");
           
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = "#dc3545";
                    isValid = false;
                } else {
                    input.style.borderColor = "#ddd";
                }
            });
           
            if (!isValid) {
                alert("Please fill in all required fields before submitting.");
                // Go to the first step with missing required fields
                for (let i = 1; i <= totalSteps; i++) {
                    const stepRequiredInputs = document.querySelectorAll(`#step${i} [required]`);
                    for (const input of stepRequiredInputs) {
                        if (!input.value.trim()) {
                            showStep(i);
                            return false;
                        }
                    }
                }
            }
           
            return isValid;
        }
        // Replace the validateCurrentStep function with this:
// function validateCurrentStep() {
//     // Get all required fields in current step
//     const requiredInputs = document.querySelectorAll(`#step${currentStep} [required]`);
//     let isValid = true;
   
//     // Highlight missing required fields but don't block navigation
//     requiredInputs.forEach(input => {
//         if (!input.value.trim()) {
//             input.style.borderColor = "#dc3545";
//             isValid = false;
//         } else {
//             input.style.borderColor = "#ddd";
//         }
//     });
   
//     // Show warning but still allow proceeding
//     if (!isValid) {
//         alert("Note: Some required fields are empty. You can proceed, but please complete them before submitting.");
//     }
   
//     return true; // Always return true to allow navigation
// }

// // Replace the nextStep function with this:
// function nextStep() {
//     if (currentStep < totalSteps) {
//         // Validate but don't block
//         validateCurrentStep();
//         showStep(currentStep + 1);
       
//         // If moving to review step, update all review fields
//         if (currentStep === totalSteps - 1) {
//             updateReviewSection();
//         }
//     }
// }

// Replace the validateForm function with this:
function validateForm() {
    // Validate all required fields in the form
    let isValid = true;
    const requiredInputs = document.querySelectorAll("[required]");
   
    requiredInputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = "#dc3545";
            isValid = false;
        } else {
            input.style.borderColor = "#ddd";
        }
    });
   
    if (!isValid) {
        const confirmSubmit = confirm("Some required fields are empty. Are you sure you want to submit?");
        if (!confirmSubmit) {
            // Go to the first step with missing required fields
            for (let i = 1; i <= totalSteps; i++) {
                const stepRequiredInputs = document.querySelectorAll(`#step${i} [required]`);
                for (const input of stepRequiredInputs) {
                    if (!input.value.trim()) {
                        showStep(i);
                        return false;
                    }
                }
            }
        }
    }
   
    return true; // Allow submission even with missing fields if user confirms
}

function updateReviewSection() {
    // Helper function for setting text
    const setText = (id, value, suffix = '') => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = value?.trim() ? value.trim() + suffix : 'N/A';
        }
    };

    // Personal Information
    setText("reviewEmployeeId", document.getElementById("employee_id")?.value);
    setText("reviewFullName", document.getElementById("full_name")?.value);
    setText("reviewGender", document.getElementById("gender")?.value);
    setText("reviewDob", document.getElementById("dob")?.value);
    setText("reviewMaritalStatus", document.getElementById("maritalStatus")?.value);
    setText("reviewNationality", document.getElementById("country")?.value);
    setText("reviewParentName", document.getElementById("parentName")?.value);

    // Contact Information
    setText("reviewMobileNumber", document.getElementById("mobileNumber")?.value);
    setText("reviewAlternatePhone", document.getElementById("alternatePhone")?.value);
    setText("reviewEmail", document.getElementById("email")?.value);
    setText("reviewPresentAddress", document.getElementById("presentAddress")?.value);
    setText("reviewPermanentAddress", document.getElementById("permanentAddress")?.value);

    // Identification & Documents
    setText("reviewPanNumber", document.getElementById("panNumber")?.value);
    setText("reviewAadhaarNumber", document.getElementById("aadhaarNumber")?.value);
    setText("reviewPassportNumber", document.getElementById("passportNumber")?.value);
    setText("reviewDrivingLicense", document.getElementById("drivingLicense")?.value);
    setText("reviewVoterId", document.getElementById("voterId")?.value);

   
    setText("review-twelfthInstitution", document.getElementById("twelfthInstitution")?.value);
setText("review-twelfthBoard", document.getElementById("twelfthBoard")?.value);
setText("review-twelfthYear", document.getElementById("twelfthYear")?.value);
setText("review-twelfthScore", document.getElementById("twelfthScore")?.value);
setText("review-twelfthStream", document.getElementById("twelfthStream")?.value);
setText("review-coreSubjects", document.getElementById("coreSubjects")?.value);

// 10th Education
setText("review-tenthInstitution", document.getElementById("tenthInstitution")?.value);
setText("review-tenthBoard", document.getElementById("tenthBoard")?.value);
setText("review-tenthYear", document.getElementById("tenthYear")?.value);
setText("review-tenthScore", document.getElementById("tenthScore")?.value);


// Undergraduate (UG) Section
setText("review-ugType", document.getElementById("ugType")?.value);


// Fresher Status
const isFresher = document.querySelector('input[name="isFresher"]:checked')?.value;
setText("review-isFresher", isFresher ? isFresher.charAt(0).toUpperCase() + isFresher.slice(1) : 'No');

if (isFresher === 'no') {
    // Show experience fields
    const experienceContainer = document.getElementById('review-experienceFields');
    if (experienceContainer) experienceContainer.style.display = 'block';

    setText("review-totalExperience", `${document.getElementById('totalYears')?.value || '0'} years, ${document.getElementById('totalMonths')?.value || '0'} months`);
    setText("review-currentCompany", document.getElementById('currentCompany')?.value);
    setText("review-currentDesignation", document.getElementById('currentDesignation')?.value);

    const joinDate = document.getElementById('currentJoiningDate')?.value || '---';
    const leaveDate = document.getElementById('currentLeavingDate')?.value || 'Present';
    setText("review-currentEmploymentPeriod", `${joinDate} to ${leaveDate}`);
}

// Previous Employments
const previousEmployments = document.querySelectorAll('.previous-employment');
const container = document.getElementById('review-previousEmployments');
container.innerHTML = '';

previousEmployments.forEach((emp, index) => {
    const company = emp.querySelector(`#previousCompany${index + 1}`)?.value;
    const designation = emp.querySelector(`#previousDesignation${index + 1}`)?.value;
    const joinDate = emp.querySelector(`#previousJoiningDate${index + 1}`)?.value || '---';
    const leaveDate = emp.querySelector(`#previousLeavingDate${index + 1}`)?.value || '---';

    const html = `
        <div class="subsection">
            <h5 class="subsection-title">
                <i class="fas fa-building"></i>
                Previous Employment #${index + 1}
            </h5>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Organization:</span>
                    <span class="info-value">${company || 'N/A'}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Role:</span>
                    <span class="info-value">${designation || 'N/A'}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Duration:</span>
                    <span class="info-value">${joinDate} to ${leaveDate}</span>
                </div>
            </div>
        </div>`;
    container.innerHTML += html;
});

// Resume Upload
setText("review-resumeUploadName", document.getElementById('resumeUploadName')?.textContent);
const ugSpecializationField = [
    document.querySelector('#beBranch option:checked')?.text,
    document.querySelector('#bscSpecialization option:checked')?.text,
    document.querySelector('#baSpecialization option:checked')?.text,
    document.querySelector('#diplomaField option:checked')?.text,
    document.getElementById('otherCourse')?.value
].find(Boolean);
setText("review-ugSpecialization", ugSpecializationField);

setText("review-ugInstitution", document.getElementById("ugInstitution")?.value);
setText("review-ugUniversity", document.getElementById("higherUGEducationBoard")?.value);
setText("review-ugYear", document.getElementById("ugYear")?.value);
setText("review-ugScore", document.getElementById("ugScore")?.value);

// Postgraduate (PG) Section
setText("review-pgType", document.getElementById("pgType")?.value);

const pgSpecializationField = [
    document.querySelector('#mtechSpecialization option:checked')?.text,
    document.querySelector('#mbaSpecialization option:checked')?.text,
    document.getElementById('otherPgCourse')?.value
].find(Boolean);
setText("review-pgSpecialization", pgSpecializationField);

setText("review-pgInstitution", document.getElementById("pgInstitution")?.value);
setText("review-pgUniversity", document.getElementById("higherPGEducationBoard")?.value);
setText("review-pgYear", document.getElementById("pgYear")?.value);
setText("review-pgScore", document.getElementById("pgScore")?.value);
    // Function to get file name from input ID
    const getFileName = (inputId) => {
    const input = document.getElementById(inputId);
    const file = input?.files[0];
    if (file) return file.name;

    // Fallback to current span text if available
    const fileNameSpan = document.getElementById(inputId + 'Name');
    const spanText = fileNameSpan?.textContent.trim();
    return spanText && spanText !== 'No file selected' ? spanText : 'Not uploaded';
};
    // Function to update the review section
    const updateReviewSection = () => {
        document.getElementById("reviewPanFile").textContent = getFileName('panFile');
        document.getElementById("reviewAadhaarFile").textContent = getFileName('aadhaarFile');
        document.getElementById("reviewPassportFile").textContent = getFileName('passportFile');
        document.getElementById("reviewLicenseFile").textContent = getFileName('licenseFile');
        document.getElementById("reviewVoterFile").textContent = getFileName('voterIdFile');
    };

    // PAN Card file
    document.getElementById('panFile').addEventListener('change', function (e) {
        const panFile = e.target.files[0];
        document.getElementById('panFileName').textContent = panFile?.name || 'No file selected';
        updateReviewSection(); // Update review section
    });

    // Aadhaar Card file
    document.getElementById('aadhaarFile').addEventListener('change', function (e) {
        const aadhaarFile = e.target.files[0];
        document.getElementById('aadhaarFileName').textContent = aadhaarFile?.name || 'No file selected';
        updateReviewSection(); // Update review section
    });

    // Passport file
    document.getElementById('passportFile').addEventListener('change', function (e) {
        const passportFile = e.target.files[0];
        document.getElementById('passportFileName').textContent = passportFile?.name || 'No file selected';
        updateReviewSection(); // Update review section
    });

    // Driving License file
    document.getElementById('licenseFile').addEventListener('change', function (e) {
        const licenseFile = e.target.files[0];
        document.getElementById('licenseFileName').textContent = licenseFile?.name || 'No file selected';
        updateReviewSection(); // Update review section
    });

    // Voter ID file
    document.getElementById('voterIdFile').addEventListener('change', function (e) {
        const voterIdFile = e.target.files[0];
        document.getElementById('voterIdFileName').textContent = voterIdFile?.name || 'No file selected';
        updateReviewSection(); // Update review section
    });
    // Health & Emergency
    setText("reviewBloodGroup", document.getElementById("bloodGroup")?.value);
    setText("reviewEsiNumber", document.getElementById("esi_number")?.value);
    setText("reviewMedicalConditions", document.getElementById("medicalConditions")?.value);
    setText("reviewEmergencyContactName", document.getElementById("emergencyContactName")?.value);
    setText("reviewEmergencyContactRelationship", document.getElementById("emergencyContactRelationship")?.value);
    setText("reviewEmergencyContactNumber", document.getElementById("emergencyContactNumber")?.value);
    // Initial update of review section

   
    updateReviewSection();
 

}

        // Initialize the form
        showStep(currentStep);

        // Photo Upload Functionality
        document.getElementById("uploadPhotoBtn").addEventListener("click", function() {
            document.getElementById("photoInput").click();
        });

        document.getElementById("photoInput").addEventListener("change", function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    employeePhoto = event.target.result;
                   
                    // Update preview in the form
                    const photoPreview = document.getElementById("photoPreview");
                    photoPreview.innerHTML = `<img src="${employeePhoto}" alt="Employee Photo">`;
                   
                    // Show the photo container
                    // document.getElementById("photoUploadContainer").style.display = "flex";
                   
                    // Update review preview
                    const reviewPhotoPreview = document.getElementById("reviewPhotoPreview");
                    reviewPhotoPreview.innerHTML = `<img src="${employeePhoto}" alt="Employee Photo">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Remove Photo Functionality
        document.getElementById("removePhotoBtn").addEventListener("click", function() {
            employeePhoto = null;
           
            // Reset preview in the form
            const photoPreview = document.getElementById("photoPreview");
            photoPreview.innerHTML = `<i class="fas fa-user" style="font-size: 60px; color: #008080;"></i>`;
           
            // Hide the photo container
            document.getElementById("photoUploadContainer").style.display = "none";
           
            // Reset review preview
            const reviewPhotoPreview = document.getElementById("reviewPhotoPreview");
            reviewPhotoPreview.innerHTML = `<i class="fas fa-user" style="font-size: 60px; color: #008080;"></i>`;
           
            // Reset file input
            document.getElementById("photoInput").value = "";
        });

        // Document Upload Functionality
        // Resume Upload
document.getElementById("uploadResumeBtn").addEventListener("click", function () {
    document.getElementById("resumeInput").click();
});

document.getElementById("resumeInput").addEventListener("change", function (e) {
    const file = e.target.files[0];
    if (file) {
        resumeFile = file;
        document.getElementById("resumePreview").textContent = file.name;
    }
});

document.getElementById("photoInput").addEventListener("change", (e) => {
    const fileName = e.target.files[0] ? e.target.files[0].name : "No file chosen";
    document.getElementById("selectedPhotoName").textContent = fileName;
});

        // Handle form submission
        document.getElementById("employeeProfileForm").addEventListener("submit", async (e) => {
            e.preventDefault();

            if (!validateForm()) {
                return;
            }
            const userId = document.querySelector('input[name="id"]').value; // ✅ this fixes the ReferenceError
    if (!userId) {
        alert('User ID is missing!');
        return;
    }

            // Collect all form data
           // Create a FormData object
const formDataToSend = new FormData();

// Append personalInfo fields
// formDataToSend.append('personalInfo.employeeId', document.getElementById("employeeId").value.trim());
// formDataToSend.append('personalInfo.fullName', document.getElementById("fullName").value.trim());
// formDataToSend.append('personalInfo.gender', document.getElementById("gender").value);
formDataToSend.append('personalInfo.dob', document.getElementById("dob").value);
formDataToSend.append('personalInfo.maritalStatus', document.getElementById("maritalStatus").value);
formDataToSend.append('personalInfo.nationality', document.getElementById("country").value.trim());
formDataToSend.append('personalInfo.parentName', document.getElementById("parentName").value.trim());

// Append photo file if available
if (document.getElementById("photoInput").files[0]) {
    formDataToSend.append('profile_picture', document.getElementById("photoInput").files[0]);
}

// Append contactInfo fields
formDataToSend.append('contactInfo.mobileNumber', document.getElementById("mobileNumber").value.trim());
formDataToSend.append('contactInfo.alternatePhone', document.getElementById("alternatePhone").value.trim());
formDataToSend.append('contactInfo.email', document.getElementById("email").value.trim());
formDataToSend.append('contactInfo.presentAddress', document.getElementById("presentAddress").value.trim());
formDataToSend.append('contactInfo.permanentAddress', document.getElementById("permanentAddress").value.trim());

// Append documents fields
formDataToSend.append('documents.panNumber', document.getElementById("panNumber").value.trim());
formDataToSend.append('documents.aadhaarNumber', document.getElementById("aadhaarNumber").value.trim());
formDataToSend.append('documents.passportNumber', document.getElementById("passportNumber").value.trim());
formDataToSend.append('documents.drivingLicense', document.getElementById("drivingLicense").value.trim());
formDataToSend.append('documents.voterId', document.getElementById("voterId").value.trim());



// Handle PAN card file
if (document.getElementById('panFile').files[0]) {
    formDataToSend.append('pan_card_file', document.getElementById('panFile').files[0]);
}

// Handle Aadhaar card file
if (document.getElementById('aadhaarFile').files[0]) {
    formDataToSend.append('aadhaar_file', document.getElementById('aadhaarFile').files[0]);
}

// Handle Passport file
if (document.getElementById('passportFile').files[0]) {
    formDataToSend.append('passport_file', document.getElementById('passportFile').files[0]);
}

// Handle Driving License file
if (document.getElementById('licenseFile').files[0]) {
    formDataToSend.append('license_file', document.getElementById('licenseFile').files[0]);
}

// Handle Voter ID file
if (document.getElementById('voterIdFile').files[0]) {
    formDataToSend.append('voter_file', document.getElementById('voterIdFile').files[0]);
}

formDataToSend.append('secondary_education', JSON.stringify({}));
formDataToSend.append('higher_secondary_education', JSON.stringify([]));
formDataToSend.append('undergraduate_education', JSON.stringify([]));
formDataToSend.append('post_graduate_education', JSON.stringify([]));
formDataToSend.append('work_experience', JSON.stringify([]));
// Append educationExperience fields
formDataToSend.append('educationExperience.highestQualification', document.getElementById("highestQualification").value.trim());
formDataToSend.append('educationExperience.institutionName', document.getElementById("institutionName").value.trim());
formDataToSend.append('educationExperience.yearOfPassing', document.getElementById("yearOfPassing").value);
formDataToSend.append('educationExperience.previousEmployers', document.getElementById("previousEmployers").value.trim());
formDataToSend.append('educationExperience.totalExperience', document.getElementById("totalExperience").value);
formDataToSend.append('educationExperience.relevantExperience', document.getElementById("relevantExperience").value);

// Append healthEmergency fields
formDataToSend.append('healthEmergency.bloodGroup', document.getElementById("bloodGroup").value);
formDataToSend.append('healthEmergency.esi_number', document.getElementById("esi_number").value);
formDataToSend.append('healthEmergency.medicalConditions', document.getElementById("medicalConditions").value.trim());
formDataToSend.append('healthEmergency.emergencyContactName', document.getElementById("emergencyContactName").value.trim());
formDataToSend.append('healthEmergency.emergencyContactRelationship', document.getElementById("emergencyContactRelationship").value.trim());
formDataToSend.append('healthEmergency.emergencyContactNumber', document.getElementById("emergencyContactNumber").value.trim());

const fileInputs = [
        'photoInput', 'panFile', 'aadhaarFile', 'passportFile',
        'licenseFile', 'voterIdFile', 'resumeUpload'
    ];
   
    fileInputs.forEach(id => {
        const input = document.getElementById(id);
        if (input.files[0]) {
            formData.append(id, input.files[0]);
        }
    });

// Log the FormData for debugging
for (let [key, value] of formDataToSend.entries()) {
    console.log(`${key}:`, value);
}
try {
    formDataToSend.append('_method', 'PUT');
        const response = await fetch(`/userleave/employeeprofile/${userId}`, {
            method: 'POST',
            body: formDataToSend,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if (response.ok) {
            alert("Profile submitted successfully!");
            window.location.href = `/userlogin/${userId}`;
        } else {
            const errorData = await response.text();
            console.error(errorData);
            alert("Something went wrong! Please try again.");
        }
    } catch (error) {
        console.error("Fetch error:", error);
        alert("An error occurred. Please check console.");
    }
});

            // // Simulate form submission
            // alert("Profile submitted successfully!");
            // console.log("Form data:", formData);
           
            // Here you would typically send the data to your backend
            // Note: For file uploads, you would need to use FormData instead of JSON
            /*
            const formDataToSend = new FormData();
            formDataToSend.append('employeeId', formData.personalInfo.employeeId);
            // ... append all other fields
            if (employeePhoto) {
                formDataToSend.append('photo', document.getElementById("photoInput").files[0]);
            }
            if (resumeFile) {
                formDataToSend.append('resume', document.getElementById("resumeInput").files[0]);
            }
            // ... append other files
           
            await fetch('/api/employee-profile', {
                method: 'POST',
                body: formDataToSend
            });
            */
     

// $(document).ready(function () {
//     $('.abhi').on('click', function (e) {
//         e.preventDefault();

//         // Retrieve the user ID
//         var userId = $('input[name="id"]').val();
//         console.log('User ID:', userId); // Debugging line

//         if (!userId) {
//             alert('User ID is missing or undefined!');
//             return;
//         }

//         // Create a FormData object
//         const formDataToSend = new FormData(document.getElementById('employeeProfileForm'));

//         // Append additional fields
//         formDataToSend.append('personalInfo.dob', document.getElementById("dob").value);
//         formDataToSend.append('personalInfo.maritalStatus', document.getElementById("maritalStatus").value);
//         formDataToSend.append('personalInfo.nationality', document.getElementById("country").value.trim());
//         formDataToSend.append('personalInfo.parentName', document.getElementById("parentName").value.trim());

//         // Append files
//         const fileInputs = {
//             'profile_picture': 'photoInput',
//             'documents.resume': 'resumeInput',
//             'documents.offerLetter': 'offerLetterInput',
//             'documents.addressProof': 'addressProofInput'
//         };

//         for (const [key, inputId] of Object.entries(fileInputs)) {
//             const fileInput = document.getElementById(inputId);
//             if (fileInput && fileInput.files[0]) {
//                 formDataToSend.append(key, fileInput.files[0]);
//             }
//         }

//         // Log FormData for debugging
//         for (let [key, value] of formDataToSend.entries()) {
//             console.log(`${key}:`, value);
//         }

//         // Make the AJAX request
//         $.ajax({
//             url: '/userleave/employeeprofile/' + userId,
//             method: 'POST',
//             data: formDataToSend,
//             processData: false,
//             contentType: false,
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             },
//             success: function (response) {
//                 alert('Profile updated successfully!');
//                 console.log(response);
//             },
//             error: function (xhr) {
//                 alert('An error occurred while updating the profile. Please try again.');
//                 console.error(xhr.responseText);
//             }
//         });
//     });
// });

document.addEventListener('DOMContentLoaded', function () {
    // Element references
    const streamSelect = document.getElementById('twelfthStream');
    const subjectsGroup = document.getElementById('subjectsGroup');
    const coreSubjects = document.getElementById('coreSubjects');

    const ugTypeSelect = document.getElementById('ugType');
    const pgTypeSelect = document.getElementById('pgType'); // Optional

    const beBranchGroup = document.getElementById('beBranchGroup');
    const bscSpecializationGroup = document.getElementById('bscSpecializationGroup');
    const baSpecializationGroup = document.getElementById('baSpecializationGroup');
    const diplomaFieldGroup = document.getElementById('diplomaFieldGroup');
    const otherCourseGroup = document.getElementById('otherCourseGroup');


    const mtechGroup = document.getElementById('mtechSpecializationGroup');
const mbaGroup = document.getElementById('mbaSpecializationGroup');
const maGroup = document.getElementById('maSpecializationGroup');
const otherPgGroup = document.getElementById('otherPgCourseGroup');
    // Function to toggle 12th stream subjects
    function toggleSubjects() {
        const isScience = streamSelect?.value === 'Science';
        if (subjectsGroup && coreSubjects) {
            subjectsGroup.style.display = isScience ? 'block' : 'none';
            coreSubjects.required = isScience;
        }
    }

    // Function to toggle UG specializations
    function toggleUgSpecializations() {
    const selectedType = ugTypeSelect?.value;

    [beBranchGroup, bscSpecializationGroup, baSpecializationGroup, diplomaFieldGroup, otherCourseGroup].forEach(group => {
        if (group) group.style.display = 'none';
    });

    switch (selectedType) {
        case 'BE':
            if (beBranchGroup) beBranchGroup.style.display = 'block';
            break;
        case 'BSc':
            if (bscSpecializationGroup) bscSpecializationGroup.style.display = 'block';
            break;
        case 'BA':
            if (baSpecializationGroup) baSpecializationGroup.style.display = 'block';
            break;
        case 'Diploma':
            if (diplomaFieldGroup) diplomaFieldGroup.style.display = 'block';
            break;
        case 'Other':
            if (otherCourseGroup) otherCourseGroup.style.display = 'block';
            break;
    }
}
    // Optional: Add logic for PG type selection
    function togglePgSpecializations() {
    const selectedType = pgTypeSelect?.value;

    [mtechGroup, mbaGroup, maGroup, otherPgGroup].forEach(group => {
        if (group) group.style.display = 'none';
    });

    switch(selectedType) {
        case 'ME':
        case 'MTech':
            if (mtechGroup) mtechGroup.style.display = 'block';
            break;
        case 'MBA':
            if (mbaGroup) mbaGroup.style.display = 'block';
            break;
        case 'MA':
            if (maGroup) maGroup.style.display = 'block';
            break;
        case 'Other':
            if (otherPgGroup) otherPgGroup.style.display = 'block';
            break;
    }
}
    // Initialize toggles and add event listeners
    if (streamSelect) {
        streamSelect.addEventListener('change', toggleSubjects);
        toggleSubjects(); // Call once on page load
    }

    if (ugTypeSelect) {
        ugTypeSelect.addEventListener('change', toggleUgSpecializations);
        toggleUgSpecializations(); // Call once on page load
    }

    if (pgTypeSelect) {
        pgTypeSelect.addEventListener('change', togglePgSpecializations);
        togglePgSpecializations(); // Call once on page load
    }
});

</script>

</body>
</html>