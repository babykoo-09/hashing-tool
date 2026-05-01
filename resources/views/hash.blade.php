<!DOCTYPE html>
<html>
<head>
    <title>Hashing Tool</title>
    <style>
        body {
            font-family: Arial;
            background: #121212;
            color: white;
            text-align: center;
            padding: 40px;
        }
        input, select, button {
            padding: 10px;
            margin: 8px;
            border-radius: 8px;
            border: none;
        }
        .box {
            background: #1e1e1e;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }
        .result {
            background: #333;
            padding: 10px;
            border-radius: 8px;
            word-break: break-all;
        }
    </style>
</head>
<body>

<h1>🔐 Hashing Tool</h1>

<!-- 🔹 HASH -->
<div class="box">
    <h2>Hash Password</h2>
    <form method="POST" action="/hash">
        @csrf

        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        <button type="button" onclick="togglePassword()">👁️</button>

        <br>

        <select name="method">
            <option value="bcrypt">Bcrypt</option>
            <option value="argon2">Argon2</option>
            <option value="sha256">SHA-256</option>
            <option value="md5">MD5</option>
        </select>

        <br>

        <button type="submit">Hash</button>
    </form>

    @if(isset($result))
        <div class="result" id="hashResult">
            {{ $result }}
        </div>
        <button onclick="copyHash()">📋 Copy</button>
    @endif
</div>

<!-- 🔹 COMPARE -->
<div class="box">
    <h2>Compare Password</h2>
    <form method="POST" action="/compare">
        @csrf

        <input type="text" name="plain" placeholder="Password asli">
        <input type="text" name="hashed" placeholder="Hash">

        <br>

        <button type="submit">Cek</button>
    </form>

    @if(isset($compare_result))
        <div class="result">
            @if($compare_result)
                ✅ Cocok!
            @else
                ❌ Tidak cocok!
            @endif
        </div>
    @endif
</div>

<script>
function togglePassword() {
    let input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}

function copyHash() {
    let text = document.getElementById("hashResult").innerText;
    navigator.clipboard.writeText(text);
    alert("Hash berhasil disalin!");
}
</script>

</body>
</html>
