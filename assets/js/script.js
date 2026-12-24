/**
 * EnrollFlow - Client-Side Validation & Interactions (jQuery 3.7.1)
 */
$(function () {
    'use strict';

    $('#navToggle').on('click', function () {
        const $nav = $('#mainNav');
        const open = $nav.toggleClass('is-open').hasClass('is-open');
        $(this).attr('aria-expanded', open ? 'true' : 'false');
    });

    $(document).on('click', '.ef-alert-close', function () {
        $(this).closest('.ef-alert').fadeOut(160, function () { $(this).remove(); });
    });

    function setErr(id, msg) {
        const $err = $('#err_' + id);
        const $field = $err.closest('.ef-field');
        if (msg) {
            $err.text(msg);
            $field.addClass('has-error');
            return false;
        }
        $err.text('');
        $field.removeClass('has-error');
        return true;
    }

    const $personalForm = $('#personalForm');
    if ($personalForm.length) {
        const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        const nameRe = /^[a-zA-Z\s.'-]+$/;
        const mobRe = /^\d{10}$/;

        $('#mobile').on('input', function () {
            const clean = $(this).val().replace(/\D/g, '').slice(0, 10);
            $(this).val(clean);
            if (clean.length === 10 && clean !== '0000000000') setErr('mobile', '');
        });

        function vName() {
            const v = $.trim($('#full_name').val());
            if (!v) return setErr('full_name', 'Full name is required.');
            if (v.length < 2 || v.length > 100) return setErr('full_name', 'Name must be 2–100 characters.');
            if (!nameRe.test(v)) return setErr('full_name', 'Use only letters, spaces, dots, hyphens, or apostrophes.');
            return setErr('full_name', '');
        }

        function vDob() {
            const v = $.trim($('#dob').val());
            if (!v) return setErr('dob', 'Date of birth is required.');
            const d = new Date(v + 'T00:00:00');
            const now = new Date();
            now.setHours(0, 0, 0, 0);
            if (isNaN(d.getTime()) || d >= now) return setErr('dob', 'Enter a valid past date of birth.');
            let age = now.getFullYear() - d.getFullYear();
            const m = now.getMonth() - d.getMonth();
            if (m < 0 || (m === 0 && now.getDate() < d.getDate())) age--;
            if (age < 14 || age > 85) return setErr('dob', 'Age must be between 14 and 85 years.');
            return setErr('dob', '');
        }

        function vEmail() {
            const v = $.trim($('#email').val());
            if (!v) return setErr('email', 'Email address is required.');
            if (!emailRe.test(v)) return setErr('email', 'Enter a valid email address.');
            return setErr('email', '');
        }

        function vMob() {
            const v = $.trim($('#mobile').val());
            if (!v) return setErr('mobile', 'Mobile number is required.');
            if (!mobRe.test(v) || v === '0000000000') return setErr('mobile', 'Enter exactly 10 digits.');
            return setErr('mobile', '');
        }

        function vGender() {
            if (!$('input[name="gender"]:checked').val()) return setErr('gender', 'Select your gender.');
            return setErr('gender', '');
        }

        function vNat() {
            const v = $.trim($('#nationality').val());
            if (!v) return setErr('nationality', 'Nationality is required.');
            return setErr('nationality', '');
        }

        $('#full_name').on('blur', vName);
        $('#dob').on('change blur', vDob);
        $('#email').on('blur', vEmail);
        $('#mobile').on('blur', vMob);
        $('input[name="gender"]').on('change', vGender);
        $('#nationality').on('blur', vNat);

        $personalForm.on('submit', function (e) {
            const ok = [vName(), vDob(), vEmail(), vMob(), vGender(), vNat()];
            if (ok.includes(false)) {
                e.preventDefault();
                const $first = $personalForm.find('.has-error').first();
                if ($first.length) $('html, body').animate({ scrollTop: $first.offset().top - 95 }, 240);
            }
        });
    }

    const $academicForm = $('#academicForm');
    if ($academicForm.length) {
        const maxBytes = 2 * 1024 * 1024;
        const exts = ['pdf', 'jpg', 'jpeg', 'png'];
        const curYear = new Date().getFullYear();

        function fmtSize(b) {
            if (b >= 1048576) return (b / 1048576).toFixed(2) + ' MB';
            if (b >= 1024) return (b / 1024).toFixed(1) + ' KB';
            return b + ' bytes';
        }

        function vFile() {
            const inp = $('#supporting_doc')[0];
            if (!inp || !inp.files || !inp.files.length) {
                $('#selectedFileDisplay').prop('hidden', true);
                return setErr('supporting_doc', '');
            }
            const f = inp.files[0];
            const ext = f.name.split('.').pop().toLowerCase();
            $('#selectedFileName').text(f.name + ' (' + fmtSize(f.size) + ')');
            $('#selectedFileDisplay').prop('hidden', false);

            if (!exts.includes(ext)) return setErr('supporting_doc', 'Only PDF, JPG, JPEG, and PNG files are allowed.');
            if (f.size > maxBytes) return setErr('supporting_doc', 'File size exceeds 2 MB.');
            if (f.size === 0) return setErr('supporting_doc', 'Selected file is empty.');
            return setErr('supporting_doc', '');
        }

        $('#supporting_doc').on('change', vFile);
        $('#clearSelectedFile').on('click', function () {
            $('#supporting_doc').val('');
            $('#selectedFileDisplay').prop('hidden', true);
            setErr('supporting_doc', '');
        });

        $('#uploadDropzone').on('dragover dragenter', function () { $(this).addClass('is-dragover'); })
            .on('dragleave drop', function () { $(this).removeClass('is-dragover'); });

        function vCourse() { return $('#course').val() ? setErr('course', '') : setErr('course', 'Select a course.'); }
        function vQual() { return $('#qualification').val() ? setErr('qualification', '') : setErr('qualification', 'Select your highest qualification.'); }
        function vInst() {
            const v = $.trim($('#institution').val());
            return v.length >= 3 ? setErr('institution', '') : setErr('institution', 'Enter institution name (min 3 characters).');
        }
        function vYear() {
            const v = $.trim($('#passing_year').val());
            const y = parseInt(v, 10);
            if (!/^\d{4}$/.test(v) || y < 1970 || y > curYear + 1) return setErr('passing_year', 'Enter a valid year (1970–' + (curYear + 1) + ').');
            return setErr('passing_year', '');
        }
        function vAddr() {
            const v = $.trim($('#address').val());
            return v.length >= 10 ? setErr('address', '') : setErr('address', 'Enter complete address (min 10 characters).');
        }
        function vDecl() { return $('#declaration').is(':checked') ? setErr('declaration', '') : setErr('declaration', 'Accept the declaration before submitting.'); }

        $('#course').on('change', vCourse);
        $('#qualification').on('change', vQual);
        $('#institution').on('blur', vInst);
        $('#passing_year').on('blur', vYear);
        $('#address').on('blur', vAddr);
        $('#declaration').on('change', vDecl);

        $academicForm.on('submit', function (e) {
            const ok = [vCourse(), vQual(), vInst(), vYear(), vAddr(), vFile(), vDecl()];
            if (ok.includes(false)) {
                e.preventDefault();
                const $first = $academicForm.find('.has-error').first();
                if ($first.length) $('html, body').animate({ scrollTop: $first.offset().top - 95 }, 240);
            }
        });
    }

    $('#printApplicationBtn').on('click', function () { window.print(); });
});
