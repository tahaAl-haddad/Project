document.getElementById("reg").onsubmit = function () {
    let emin = document.getElementById("email").value;
    let emiR = /\w+@+(gmail|yahoo|hotmail|alaa)+.+(com|net|org|info|edu)$/is.test(emin);

    function isStrongPassword(password) {
        const minLength = 8;
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const hasNumbers = /[0-9]/.test(password);
        const hasSpecialCharacters = /[!@#$%^&*(),.?":{}|<>]/.test(password);

        return (
            password.length >= minLength &&
            hasUpperCase &&
            hasLowerCase &&
            hasNumbers &&
            hasSpecialCharacters
        );
    }

    // التحقق من أن حقل الاسم يحتوي على اسمين على الأقل
    const nameValue = document.querySelector("#name").value.trim();
    if (nameValue === "") {
        alert("يجب عليك إدخال الاسم");
        return false;
    }
    if (!/^[A-Za-z\u0600-\u06FF\s]{2,}$/.test(nameValue) || nameValue.split(" ").length < 2) {
        alert("يجب عليك إدخال الاسم مع اللقب ");
        return false;
    }
    if( document.getElementById("passNo").value ==""){
        alert("insert the passport number");
        return false;}

    const password = document.querySelector("#pass").value;
    if (!isStrongPassword(password)) {
        alert("يجب عليك إدخال كلمة مرور قوية");
        return false;
    }
    if (document.querySelector("#pass1").value.length == 0) {
        alert("يجب عليك إعادة كلمة المرور");
        return false;
    }
    if (document.querySelector("#pass1").value != document.querySelector("#pass").value) {
        alert("إعادة كلمة المرور غير صحيحة");
        return false;
    }
    if (emin === "") {
        alert("يجب عليك إدخال البريد الالكتروني");
        return false;
    }
    if (emiR === false) {
        alert("يجب عليك إدخال البريد الالكتروني بشكل صحيح");
        return false;
    }
    if (document.getElementById("tel").value == "" || isNaN(document.getElementById("tel").value)) {
        alert("يجب عليك إدخال الرقم ويجب أن يكون بشكل صحيح");
        return false;
    }
    if (document.Register.user_gender[0].checked == false && document.Register.user_gender[1].checked == false) {
        alert("يجب عليك اختيار الجنس");
        return false;
    }
    if (document.querySelector("#country").selectedIndex == 0) {
        alert("يجب عليك اختيار الدولة");
        return false;
    }
    
    if (/.+(JPEG|BMP|GIF|PNG|SVG)$/is.test(document.querySelector("#user_comment").value.length) == true) {
        alert("يجب عليك كتابة تعليق");
        return false;
    }
    return true;
}

function validateFile() {
    var fileInput = document.getElementById('fileInput');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpeg|\.jpg|\.bmp|\.gif|\.png|\.svg)$/i;
    if (!allowedExtensions.exec(filePath)) {
        alert('Please upload a file with one of the following extensions: JPEG, BMP, GIF, PNG, SVG.');
        fileInput.value = '';
        return false;
    } else {
        alert('File is valid!');
    }
}

function theChecker() {
    if (document.Register.agree.checked == true)
        document.Register.ok.disabled = false;
    else
        document.Register.ok.disabled = true;
}

document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('pass');
    const confirmPasswordInput = document.getElementById('pass1');

    // تحديث لون حدود حقل كلمة المرور بناءً على قوتها
    passwordInput.addEventListener('input', () => {
        const strength = evaluatePasswordStrength(passwordInput.value);
        updatePasswordInputColor(passwordInput, strength);
    });

    // تحديث لون حدود حقل تأكيد كلمة المرور بناءً على التطابق
    confirmPasswordInput.addEventListener('input', () => {
        updateConfirmPasswordColor(confirmPasswordInput, passwordInput.value);
    });
});

// دالة لتقييم قوة كلمة المرور
function evaluatePasswordStrength(password) {
    const conditions = [
        /[A-Z]/.test(password), // يحتوي على حرف كبير
        /[a-z]/.test(password), // يحتوي على حرف صغير
        /\d/.test(password),    // يحتوي على رقم
        /[@$!%*?&]/.test(password), // يحتوي على رمز خاص
        password.length >= 8    // طول كلمة المرور 8 أحرف على الأقل
    ];

    // عدد الشروط المحققة
    return conditions.filter(condition => condition).length;
}

// دالة لتحديث لون حدود حقل كلمة المرور بناءً على القوة
function updatePasswordInputColor(inputField, strength) {
    if (strength >= 4) {
        inputField.style.borderColor = 'green'; // قوي
    } else if (strength === 3) {
        inputField.style.borderColor = 'orange'; // متوسط
    } else {
        inputField.style.borderColor = 'red'; // ضعيف
    }
}

// دالة لتحديث لون حدود حقل تأكيد كلمة المرور بناءً على التطابق
function updateConfirmPasswordColor(confirmInput, password) {
    if (confirmInput.value === password) {
        confirmInput.style.borderColor = 'green'; // متطابق
    } else {
        confirmInput.style.borderColor = 'red'; // غير متطابق
    }
}
document.addEventListener("click", function() {
    const goBackButton = document.getElementById("Back");
    goBackButton.addEventListener("click", function() {
        window.history.back();
});
});