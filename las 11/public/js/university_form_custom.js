// university_form.js

let faculties = [];

function addFaculty() {
    const index = faculties.length;
    const container = document.getElementById('faculties-container');

    const div = document.createElement('div');
    div.className = 'faculty-container';
    div.innerHTML = `
        <div class="input-group">
            <label>اسم الكلية</label>
            <input type="text" name="faculties[${index}][name]" placeholder="اسم الكلية" required>
        </div>
        <div class="input-group">
            <label>التخصصات</label>
            <div class="departments-container" id="departments-container-${index}"></div>
            <button type="button" onclick="addDepartment(${index})">إضافة تخصص</button>
        </div>
    `;
    container.appendChild(div);

    faculties.push({
        name: '',
        departments: []
    });
}

function addDepartment(facultyIndex) {
    const container = document.getElementById(`departments-container-${facultyIndex}`);
    const departmentIndex = faculties[facultyIndex].departments.length;

    const wrapper = document.createElement('div');
    wrapper.className = 'department-wrapper';
    wrapper.innerHTML = `
        <div class="input-group">
            <label>اسم التخصص</label>
            <input type="text" name="faculties[${facultyIndex}][departments][${departmentIndex}][name]" placeholder="اسم التخصص" required>
        </div>
        <div class="input-group">
            <label>وصف التخصص</label>
            <textarea name="faculties[${facultyIndex}][departments][${departmentIndex}][description]" placeholder="وصف التخصص"></textarea>
        </div>
        <div class="input-group">
            <label>شعار التخصص</label>
            <input type="file" name="faculties[${facultyIndex}][departments][${departmentIndex}][logo]" accept="image/*">
        </div>
    `;

    container.appendChild(wrapper);

    faculties[facultyIndex].departments.push({});
}

function previewLogo(event) {
    const input = event.target;
    const preview = document.getElementById('logo-preview');
    if (input.files && input.files[0]) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
    }
}

function triggerFileInput() {
    document.getElementById('logo').click();
}
