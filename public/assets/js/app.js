// /public/assets/js/app.js

document.getElementById("resultForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("fetch_result.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        const resultArea = document.getElementById("resultArea");
        resultArea.innerHTML = "";

        if (!data.status) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: data.message
            });
            return;
        }

        // Build Result UI
        let html = `
            <div class="bg-gray-50 p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-2">${data.student_name}</h3>
                <p class="mb-1"><strong>Semester GPA:</strong> ${data.semester_gpa}</p>
                <p class="mb-4"><strong>Status:</strong> ${data.semester_status}</p>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">Course Code</th>
                                <th class="px-4 py-2 border">Title</th>
                                <th class="px-4 py-2 border">Credit</th>
                                <th class="px-4 py-2 border">Grade</th>
                                <th class="px-4 py-2 border">Point</th>
                            </tr>
                        </thead>
                        <tbody>
        `;

        data.subjects.forEach(subject => {
            html += `
                <tr class="text-center">
                    <td class="px-4 py-2 border">${subject.course_code}</td>
                    <td class="px-4 py-2 border text-left">${subject.title}</td>
                    <td class="px-4 py-2 border">${subject.credit}</td>
                    <td class="px-4 py-2 border">${subject.letter_grade}</td>
                    <td class="px-4 py-2 border">${subject.grade_point}</td>
                </tr>
            `;
        });

        html += `
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        resultArea.innerHTML = html;

        // Reset form after success
        document.getElementById("resultForm").reset();

    })
    .catch(() => {
        Swal.fire({
            icon: "error",
            title: "Server Error",
            text: "Something went wrong. Try again."
        });
    });
});