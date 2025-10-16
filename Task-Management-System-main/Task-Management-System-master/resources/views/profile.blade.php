@extends('user-layout')

@section('content')
<div class="main-content">
    <!-- Welcome Header -->
    <div class="welcome-header">
        <h2>Welcome <span>{{ auth()->user()->first_name }}</span></h2>
    </div>

    <style>
/* Main Layout */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8fafc;
    margin: 0;
    padding: 0;
    color: #333;
}

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background: #2c3e50;
    color: white;
    padding: 20px 0;
    z-index: 1000;
}

.main-content {
    margin-left: 250px;
    padding: 30px;
    width: calc(100% - 250px);
}

/* Welcome Header */
.welcome-header {
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
}

.welcome-header h2 {
    font-size: 24px;
    font-weight: 600;
    color: #2c3e50;
}

.welcome-header h2 span {
    color: #00796b;
    font-weight: 700;
}

/* Profile Page Container */
.profile-page-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

/* Main Container */
.profile-main-container {
    display: flex;
    gap: 30px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    padding: 30px;
    margin-top: 20px;
}

/* Profile Section */
.profile-section {
    width: 35%;
    min-width: 300px;
}

.profile-card {
    background: #f9fafb;
    border-radius: 10px;
    padding: 5px;
    height: 100%;
    border: 1px solid #e5e7eb;
}

.profile-heading {
    font-size: 18px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.profile-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}

.profile-pic-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

#profile-pic {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #e0e0e0;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
}

#upload-btn, #save-profile-btn {
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

#upload-btn {
    background: #008080;
    color: white;
}

#save-profile-btn {
    background: #2ecc71;
    color: white;
}

#upload-btn:hover, #save-profile-btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.profile-info {
    text-align: center;
    width: 100%;
}

.profile-info h3 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 5px;
    color: #2c3e50;
}

.profile-info p {
    font-size: 15px;
    color: #6b7280;
    margin: 0;
    font-weight: 500;
}

/* Form Section */
.form-section {
    flex: 1;
    background: #f9fafb;
    border-radius: 10px;
    padding: 25px;
    border: 1px solid #e5e7eb;
}

.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    flex: 1;
}

.full-width {
    width: 100%;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 500;
    color: #4b5563;
}

input, select {
    width: 100%;
    padding: 12px 8px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    font-size: 14px;
    background-color: white;
    transition: all 0.3s ease;
}

input:focus, select:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

input[readonly], input[disabled], select[disabled] {
    background-color: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.edit-btn, .save-btn {
    padding: 10px 25px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.edit-btn {
    background: #008080;
    color: white;
}

.save-btn {
    background: #2ecc71;
    color: white;
}

.edit-btn:hover, .save-btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    .profile-main-container {
        flex-direction: column;
    }
    
    .profile-section, .form-section {
        width: 100%;
    }
}

@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .main-content {
        padding: 20px;
    }
    
    .profile-main-container {
        padding: 20px;
    }
}
</style>

    <div class="profile-page-container">
        <!-- Main Container -->
        <div class="profile-main-container">
            <!-- Left Profile Section -->
            <div class="profile-section">
                <div class="profile-card">
                    <h2 class="profile-heading">User Profile</h2>
                    
                    <div class="profile-content">
                        <div class="profile-pic-section">
                            @if(auth()->check() && auth()->user()->profile_picture)
                                <img src="{{ asset('uploads/' . auth()->user()->profile_picture) }}" alt="Profile" id="profile-pic"
                                    onerror="this.src='{{ asset('images/pro.png') }}'">
                            @else
                                <img src="{{ asset('images/pro.png') }}" alt="Default Profile" id="profile-pic">
                            @endif

                            <form action="{{ route('profile.update', ['id' => auth()->user()->id]) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="buttons">
                                    <input type="file" name="profile_picture" id="upload" hidden required/>
                                    <button type="button" id="upload-btn">Upload New Photo</button>
                                    <button type="submit" id="save-profile-btn">Save Profile</button>
                                </div>
                            </form>
                        </div>

                        <div class="profile-info">
                            <h3>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h3>
                            <p>{{ auth()->user()->role }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form Section -->
        
            <div class="form-section">
            <form action="{{ route('profile.update', ['id' => auth()->user()->id]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-row">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" 
    value="{{ old('first_name', auth()->user()->first_name) }}" 
    class="once-editable" 
    {{ auth()->user()->is_edited ? 'disabled' : '' }}>

        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="{{ old('last_name', auth()->user()->last_name) }}" class="once-editable" 
            {{ auth()->user()->is_edited ? 'disabled' : '' }}>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Gender</label>
            <select name="gender" class="once-editable" 
            {{ auth()->user()->is_edited ? 'disabled' : '' }}>
                <option value="Male" {{ auth()->user()->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ auth()->user()->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role" class="once-editable" 
            {{ auth()->user()->is_edited ? 'disabled' : '' }}>
                <option value="User" {{ auth()->user()->role == 'User' ? 'selected' : '' }}>User</option>
                <option value="Developer" {{ auth()->user()->role == 'Developer' ? 'selected' : '' }}>Developer</option>
                <option value="Tester" {{ auth()->user()->role == 'Tester' ? 'selected' : '' }}>Tester</option>
                <option value="Graphic Designer" {{ auth()->user()->role == 'Graphic Designer' ? 'selected' : '' }}>Graphic Designer</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="always-editable" readonly>
        </div>
        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" value="{{ old('dob', auth()->user()->dob) }}" class="once-editable" 
            {{ auth()->user()->is_edited ? 'disabled' : '' }}>
        </div>
    </div>

    <div class="form-group full-width">
        <label>My Email Address</label>
        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" readonly>
    </div>

    <div class="form-group full-width">
        <label>My Employee ID</label>
        <input type="text" name="employee_id" value="{{ old('employee_id', auth()->user()->employee_id) }}" readonly>
    </div>

    <div class="form-actions">
        <button type="button" id="editButton" class="edit-btn">Edit</button>
        <button type="submit" id="saveButton" class="save-btn" style="display:none;">Save</button>
    </div>
</form>
</div>

        </div>
    </div>
</div>
<script>
$(document).ready(function () {
    // Profile picture upload logic
    $("#upload-btn").click(function () {
        $("#upload").click();
    });

    $("#upload").change(function () {
        if (this.files.length > 0) {
            $("#save-profile-btn").prop("disabled", false);
            const reader = new FileReader();
            reader.onload = function (e) {
                $("#profile-pic").attr("src", e.target.result);
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Check if user is already edited (from DB)
    let isEdited = {{ auth()->user()->is_edited ? 'true' : 'false' }};

    // Disable fields if already edited
    if (isEdited) {
        $(".once-editable").attr("disabled", true);
    }

    // Enable editing on "Edit" button click
    $("#editButton").click(function () {
        if (!isEdited) {
            $(".once-editable").removeAttr("disabled"); // Enable only if not edited before
        }
        $(".always-editable").removeAttr("readonly"); // Phone number always editable
        $("#saveButton").show();
        $("#editButton").hide();
    });

    // Save button functionality
    $("#saveButton").click(function () {
    // Enable fields before submitting
    $(".once-editable").removeAttr("disabled");
    $(".always-editable").removeAttr("readonly");

    $("form").submit();
});

});

</script>




@endsection