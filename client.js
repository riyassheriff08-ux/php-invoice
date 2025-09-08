document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const formError = document.getElementById("form-error");
    const tableError = document.getElementById("table-error");
    const addBtn = document.querySelector(".add-invoice-btn");
    const tbody = document.getElementById("invoice-body");


    



    // Select all form inputs except hidden/submit
    const formInputs = form.querySelectorAll("input:not([type='hidden']):not([type='submit'])");

    // Validation
    form.addEventListener("submit", function (e) {
        let valid = true;

        // Clear old errors
        formError.textContent = "";
        tableError.textContent = "";

        // ✅ Validate form fields
        formInputs.forEach(input => {
            if (input.value.trim() === "") {
                valid = false;
            }
        });
        if (!valid) {
            formError.textContent = " Please fill all form fields";
        }

        // ✅ Validate table rows
        let tableValid = true;
        const rows = tbody.querySelectorAll("tr");
        rows.forEach(row => {
            const inputs = row.querySelectorAll("input");
            inputs.forEach(inp => {
                if (inp.value.trim() === "") {
                    tableValid = false;
                }
            });
        });

        if (!tableValid) {
            valid = false;
            tableError.textContent = " Please fill all table fields";
        }

        // Stop form submit if invalid
        if (!valid) {
            e.preventDefault();
        }
    });

    // ✅ Hide form error when typing
    formInputs.forEach(input => {
        input.addEventListener("input", () => {
            formError.textContent = "";
        });
    });

    // ✅ Hide table error when typing
    tbody.addEventListener("input", () => {
        tableError.textContent = "";
    });


// Totals
const subTotalEl = document.getElementById("sub_total_display");
const cgstEl = document.getElementById("cgst_display");
const sgstEl = document.getElementById("sgst_display");
const totalEl = document.getElementById("total_display");

const subTotalInput = document.getElementById("sub_total");
const cgstInput = document.getElementById("cgst");
const sgstInput = document.getElementById("sgst");
const gstAmountInput = document.getElementById("gst_amount");
const totalInput = document.getElementById("Total");

function calculate() {
    let subTotal = 0;
    const inputs = tbody.querySelectorAll("td:nth-child(4) input");
    inputs.forEach(input => {
        const val = parseFloat(input.value) || 0;
        subTotal += val;
    });

    const cgst = subTotal * 0.09;
    const sgst = subTotal * 0.09;
    const gst = cgst + sgst;
    const total = subTotal + gst;

    subTotalEl.textContent = subTotal.toFixed(2);
    cgstEl.textContent = cgst.toFixed(2);
    sgstEl.textContent = sgst.toFixed(2);
    totalEl.textContent = total.toFixed(2);

    subTotalInput.value = subTotal.toFixed(2);
    cgstInput.value = cgst.toFixed(2);
    sgstInput.value = sgst.toFixed(2);
    gstAmountInput.value = gst.toFixed(2);
    totalInput.value = total.toFixed(2);
}

// Add row
function addInvoiceRow() {
    const tbody = document.getElementById("invoice-body");
    const rowCount = tbody.querySelectorAll("tr").length;

    if (rowCount >= 2) {
        alert("You can only add 2 rows.");
        return;
    }

    const row = document.createElement("tr");
    row.innerHTML = `
            <td><input type="text" placeholder=""></td>
            <td>
            <select name="job_title" class="job-dropdown">
                <option value="">-- Select Job Title --</option>
                <option value="Software Engineer">Software Engineer</option>
                <option value="HR Manager">HR Manager</option>
                <option value="Data Analyst">Data Analyst</option>
                <option value="UI/UX Designer">UI/UX Designer</option>
                <option value="Project Manager">Project Manager</option>
            </select>
        </td>
            <td><input type="date" name="created_date"></td>
            <td><input type="number" class="remuneration" placeholder=""></td>
            <td class="delete-cell">
                <button type="button" onclick="deleteRow(this)" style="background:none;border:none;cursor:pointer;">🗑️</button>
            </td>
        `;
    tbody.appendChild(row);
}

// Delete row
function deleteRow(btn) {
    const row = btn.closest("tr");
    if (row) row.remove();
    calculate();
}

// Events
document.addEventListener("input", function (e) {
    if (e.target.matches("tbody td:nth-child(4) input")) {
        calculate();
    }
});
addBtn.addEventListener("click", addInvoiceRow);

// Make deleteRow global
window.deleteRow = deleteRow;

// Initial calculation
calculate();
});
