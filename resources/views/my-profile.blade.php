<?php
// Simulasi $user dari session
$user = $user ?? [];
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>My Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            background-color: #006400;
        }

        header {
            background-color: rgba(0, 100, 0, 0.9);
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(6px);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.25);
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            border: 3px solid #006400;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #004d00;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-save {
            background: #27ae60;
            color: white;
        }

        .btn-save:hover {
            background: #1f8b4d;
        }

        .btn-discard {
            background: #e74c3c;
            color: white;
        }

        .btn-discard:hover {
            background: #c0392b;
        }

        .checkbox-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-right input[type="checkbox"] {
            margin: 0;
        }

         .back-btn {
            position: absolute;
            left: 20px;
            top: 15px;
            background: #fff;
            color: #006400;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #e6ffe6;
        }
    </style>
</head>

<body>
    <header>
        <button class="back-btn" onclick="window.location.href='{{ url('/') }}'">← Back</button>
        My Profile
    </header>

    <div class="profile-container">
        <img id="previewImage" class="profile-pic"
            src="{{ $user->image ? asset($user->image) : 'https://via.placeholder.com/200' }}" alt="Profile">

        <form method="POST" action="{{ route('my-profile.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="profileImage">Profile Picture</label>
                <input type="file" id="profileImage" name="profileImage" accept="image/*">
            </div>

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname"
                    value="{{ old('fullname', $user->fullname ?? '') }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                    class="form-control" required>
            </div>

            @if ($user->role === 'alumni')
                <div class="form-group">
                    <label for="batch">Graduate Year (Alumni Only)</label>
                    <input type="text" id="batch" name="batch" value="{{ old('batch', $user->batch ?? '') }}"
                        placeholder="Contoh: 2022">
                </div>
            @endif

            <div class="form-group">
                <label for="pekerjaan">Jobs</label>
                <input type="text" id="pekerjaan" name="pekerjaan"
                    value="{{ old('pekerjaan', $user->pekerjaan ?? '') }}" class="form-control">
            </div>

            <div class="form-group">
                <label for="jawatan">Positions</label>
                <input type="text" id="jawatan" name="jawatan"
                    value="{{ old('jawatan', $user->jawatan ?? '') }}">
            </div>

            <div class="form-group">
                <label for="target">Current Targets</label>
                <textarea id="target" name="target" rows="3">{{ old('target', $user->target ?? '') }}</textarea>
            </div>

            <!-- ✅ Checkbox betul-betul selari dengan teks -->
            <div class="form-group" style="margin-top: 15px;">
                <div style="display: flex; align-items: center;">
                    <input type="checkbox" name="is_public" value="1"
                        {{!empty($user->is_public) && $user->is_public == 1 ? 'checked' : '' }}
                        style="width: 18px; height: 18px; accent-color: #006400; cursor: pointer; margin-right: 8px;">
                    <label for="is_public"
                        style="font-weight: 500; color: #004d00; margin: 0; cursor: pointer;"><b>Show my profile publicly</b></label>
                </div>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <input type="text" id="role" value="{{ ucfirst($user->role ?? '') }}" readonly>
            </div>

            <div class="btn-group">
                <button type="button" class="btn btn-discard" onclick="window.location.href='/'">Remove
                    Changes</button>
                <button type="submit" class="btn btn-save">Save Changes</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('profileImage').addEventListener('change', e => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = ev => document.getElementById('previewImage').src = ev.target.result;
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
