<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/Mart/css/style.css<?php echo "?t=" . time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Lora:wght@600;700&display=swap" rel="stylesheet" />
    <script src="/Mart/js/script.js<?php echo "?t=" . time(); ?>"></script>
    <script src="/Mart/js/angular.js"></script>
</head>

<body class="dot">
    <a id="sell" class="nav-link" href="/Mart/index.php" >Home</a>
    <div class="containerr">
        <div class="headerr">
            <div class="logoo">🎓</div>
            <h1>University Enrollment</h1>
            <p class="jok">Enrollment Form For 2025 - 2026</p>
        </div>
        <div class="cardd">
            <div class="sectionn">
                <div class="section-label" class="jok">Personal Information</div>
                <div class="roww">
                    <div class="fieldd">
                        <label class="jok">First Name <span class="req">*</span></label>
                        <input type="text" placeholder="First name" required />
                    </div>
                    <div class="fieldd">
                        <label class="jok">Last Name <span class="req">*</span></label>
                        <input type="text" placeholder="Last name" required />
                    </div>
                    <div class="fieldd">
                        <label class="jok">Date of Birth <span class="req">*</span></label>
                        <input type="date" required />
                    </div>
                    <div class="fieldd">
                        <label class="jok">Gender <span class="req">*</span></label>
                        <select required>
                            <option value="" disabled selected>Select</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="fieldd">
                        <label class="jok">Nationality <span class="req">*</span></label>
                        <input type="text" placeholder="e.g. Cambodian" required />
                    </div>
                    <div class="fieldd">
                        <label class="jok">National ID / Passport No.</label>
                        <input type="text" placeholder="ID number" />
                    </div>
                    <div class="fieldd full">
                        <label class="jok">Home Address <span class="req">*</span></label>
                        <input type="text" placeholder="Village, Commune, District/Town, Country" required />
                    </div>
                </div>
            </div>
            <div class="sectionn">
                <div class="section-label" class="jok">Contact Details</div>
                <div class="roww">
                    <div class="fieldd">
                        <label class="jok">Email Address <span class="req">*</span></label>
                        <input type="email" placeholder="you@email.com" required />
                    </div>
                    <div class="fieldd">
                        <label class="jok">Phone Number <span class="req">*</span></label>
                        <input type="tel" placeholder="+855 ********" required />
                    </div>
                </div>
            </div>
            <div class="sectionn">
                <div class="section-label" class="jok">University Information</div>
                <div class="roww">
                    <div class="fieldd">
                        <label class="jok">Faculty / Department <span class="req">*</span></label>
                        <select required>
                            <option value="" disabled selected>Select faculty</option>
                            <option>Faculty of Engineering</option>
                            <option>Faculty of Science</option>
                            <option>Faculty of Arts & Humanities</option>
                            <option>Faculty of Business</option>
                            <option>Faculty of Law</option>
                            <option>Faculty of Medicine</option>
                            <option>Faculty of Education</option>
                            <option>Faculty of Social Sciences</option>
                        </select>
                    </div>
                    <div class="fieldd">
                        <label class="jok">Program / Major <span class="req">*</span></label>
                        <input type="text" placeholder="e.g. Computer Science" required />
                    </div>
                    <div class="fieldd">
                        <label class="jok">Degree Level <span class="req">*</span></label>
                        <select required>
                            <option value="" disabled selected>Select level</option>
                            <option>Bachelor's</option>
                            <option>Master's</option>
                            <option>PhD / Doctorate</option>
                            <option>Diploma</option>
                        </select>
                    </div>
                    <div class="fieldd">
                        <label class="jok">Study Mode <span class="req">*</span></label>
                        <select required>
                            <option value="" disabled selected>Select mode</option>
                            <option>Full-time</option>
                            <option>Part-time</option>
                            <option>Online</option>
                        </select>
                    </div>
                    <div class="fieldd full">
                        <label class="jok">Enrollment Type</label>
                        <div class="radio-row">
                            <label class="radio-option"><input type="radio" name="enrollment" value="new" checked />
                                <p class="jok">New Student</p>
                            </label>
                            <label class="radio-option"><input type="radio" name="enrollment" value="transfer" />
                                <p class="jok">Transfer Student</p>
                            </label>
                            <label class="radio-option"><input type="radio" name="enrollment" value="returning" />
                                <p class="jok">Returning Student</p>
                            </label>
                        </div>
                    </div>
                    <div class="fieldd full">
                        <label class="jok">Previous Institution</label>
                        <input type="text" placeholder="Name of previous university or college" />
                    </div>
                </div>
            </div>
            <div class="sectionn">
                <div class="section-label" class="jok">Emergency Contact</div>
                <div class="roww">
                    <div class="fieldd">
                        <label class="jok">Full Name <span class="req">*</span></label>
                        <input type="text" placeholder="Contact name" required />
                    </div>
                    <div class="fieldd">
                        <label class="jok">Relationship <span class="req">*</span></label>
                        <select required>
                            <option value="" disabled selected>Select</option>
                            <option>Parent</option>
                            <option>Sibling</option>
                            <option>Spouse</option>
                            <option>Guardian</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="fieldd full">
                        <label class="jok">Phone Number <span class="req">*</span></label>
                        <input type="tel" placeholder="+855 ********" required />
                    </div>
                </div>
            </div>
            <div class="sectionn">
                <div class="section-label" class="jok">Additional Information</div>
                <div class="fieldd">
                    <label class="jok">Special Requirements or Notes</label>
                    <textarea placeholder="Disabilities, medical conditions, scholarship applications, or anything else we should know..."></textarea>
                </div>
            </div>
            <div class="form-footer">
                <span class="note" class="jok"><span class="req">*</span> Required fields</span>
                <button class="btnn" id="submitBtn" onclick="handleSubmit(event)">SUBMIT</button>
            </div>
        </div>
    </div>
</body>

</html>