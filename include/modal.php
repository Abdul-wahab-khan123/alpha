<style>

select:focus,
input:focus,
textarea:focus {
    outline: none !important;
    box-shadow: none !important;
    border: 1px solid var(--main-color) !important;
}

button,
input,
textarea {
    transition: border 0.3s ease;
}


.button-modal .modal-dialog .modal-content .modal-header h5 {
    font-size: 30px;
    font-weight: 700;
}

.button-modal .modal-dialog .modal-content .modal-header .btn-close {
    opacity: 1;
    border-radius: 50%;
    height: 20px;
    width: 20px;
    color: #ffffff !important;
    border: 2px solid #000;
    font-size: 14px;
}

.button-modal .modal-dialog .modal-content .modal-body .form-group {
    margin: 0px 0px 15px;
}

.button-modal .modal-dialog .modal-content .modal-body .form-label,
.button-modal .modal-dialog .modal-content .modal-body .form-group .form-label {
    color: #000;
    font-size: 17px;
    margin: 0px 7px 4px;
}

.button-modal .modal-dialog .modal-content .modal-body .form-group .form-control {
    border-radius: 0;
    padding: 10px 14px;
    font-size: 15px;
    color: #000;
    background: #e7e7e7;
    height: 50px;
    border-radius: 8px;
}

.button-modal .modal-dialog .modal-content #calendarInput,
.custom-select-wrapper select.form-select {
    padding: 10px 40px 10px 10px;
    /* right padding for icon space */
    font-size: 16px;
    color: #000;
    background: #e7e7e7 url("data:image/svg+xml;charset=UTF8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='black' class='bi bi-caret-down-fill' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C2.14 5.3 2.38 4.75 2.83 4.75h10.34c.45 0 .69.55.379.908l-4.796 5.482a.5.5 0 0 1-.756 0z'/%3E%3C/svg%3E") no-repeat right 10px center;
    background-size: 16px 16px;
    appearance: none;
    /* Hide default arrow */
    -webkit-appearance: none;
    -moz-appearance: none;
    border-radius: 8px;
    height: 50px;
}


.button-modal .modal-dialog .modal-content .modal-footer .btn-close {
    background: #000;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px 37px;
    opacity: 1;
    font-size: 16px;
}

.button-modal .modal-dialog .modal-content .modal-footer .btn-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px 37px;
    background-color: #dc3545;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 16px;
    transition: all .3s ease-in-out;
}
.button-modal .modal-dialog .modal-content .modal-footer .btn-submit:hover{
    background: var(--main-color);
}

.button-modal .modal-dialog.modal-lg.button-modal-lg {
    max-width: 600px;
    margin-top: 15px;
}

.form-step {
    display: none;
    transition: all 0.3s ease;
}

.form-step.active {
    display: block;
}

.form-step {
    display: none;
}

.form-step.active {
    display: block;
}

.form-navigation .submit-btn,
.form-navigation .back-btn,
.form-navigation .next-btn {
    padding: 12px 35px;
    background-color:var(--main-color);
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 17px;
    transition: all .3s ease-in-out;
}
.form-navigation .submit-btn:hover,
.form-navigation .back-btn:hover,
.form-navigation .next-btn:hover{
   background: #dc3545;
}

.form-navigation {
    margin-top: 20px;
    display: flex;
    gap: 10px;
    justify-content: end;
}
</style>
<!-- Modal -->
<div class="modal fade button-modal" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg button-modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookingModalLabel">Contact Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Inside modal-body -->
                <div class="row">
                    <div class="col-12">
                        <div class="multi-step-form">
                            <!-- Step 1 -->
                            <div class="form-step step-1 active">
                                <div class="form-group">
                                    <label for="nameInput" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="nameInput" placeholder="Your name">
                                </div>
                                <div class="form-group">
                                    <label for="emailInput" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="emailInput"
                                        placeholder="name@example.com">
                                </div>
                                <div class="form-group">
                                    <label for="phoneInput" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phoneInput"
                                        placeholder="+1-XXX-XXXXXXX">
                                </div>
                                <div class="form-group">
                                    <label for="organizationInput" class="form-label">Company</label>
                                    <input type="text" class="form-control" id="CompanyInput"
                                        placeholder="Your organization">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">How long you have been an agent?</label>
                                    <input type="text" class="form-control" placeholder="">
                                </div>
                                <div class="form-group custom-select-wrapper">
                                    <label class="form-label">Deals in last 12 months</label>
                                    <select class="form-select">
                                        <option selected>Select</option>
                                        <option value="1">0 to 10</option>
                                        <option value="2">10 to 25</option>
                                        <option value="3">25 to 50</option>
                                        <option value="4">50 to 100</option>
                                        <option value="5">100+</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Biggest areas to improve</label>
                                    <input type="text" class="form-control" placeholder="">
                                </div>
                                <div class="form-group custom-select-wrapper">
                                    <label class="form-label">Last 12 months income</label>
                                    <select class="form-select">
                                        <option selected>Select</option>
                                        <option value="1">$0 to $50k</option>
                                        <option value="2">$50k to $100k</option>
                                        <option value="3">$100k to $250k</option>
                                        <option value="4">$250k to $500k</option>
                                        <option value="5">$500k+</option>
                                    </select>
                                </div>
                                <div class="form-navigation">
                                    <button class="btn next-btn">Next</button>
                                </div>
                            </div>
                            <!-- Step 2 -->
                            <div class="form-step step-2">
                                <div class="form-group">
                                    <label class="form-label">Pick a Date</label>
                                    <input type="date" class="form-control" id="calendarInput">
                                </div>
                                <div class="form-navigation">
                                    <button class="btn back-btn">Back</button>
                                    <button class="btn submit-btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>