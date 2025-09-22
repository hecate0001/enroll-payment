<?php

if (isset($_GET['new']) && $_GET['new'] === '1') {
    unset($_SESSION['form_data']);
}

require '../controller/student-controller.php';
$formData = $_SESSION['form_data'] ?? [];
?>


<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<?php if (!empty($errors)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: 'Form Submission Error',
                html: `<?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>`,
            });
        });
    </script>
<?php endif; ?>
<body>
    <div class="relative min-h-screen w-full flex items-center justify-center bg-gray-900">
        <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
        <div class="max-w-4xl mx-auto p-6 border border-gray-700 rounded-lg shadow-sm bg-gray-800 z-10 w-full mt-4">
            <?php
            $errors = $_SESSION['errors'] ?? [];
            unset($_SESSION['errors']);

            $formData = $_SESSION['form_data'] ?? [];
            ?>
        <form method="POST" class="flex flex-col gap-2 w-full text-base">
            <h1 class="text-2xl font-bold mb-4 text-white text-center">NCST Student Registration</h1>
            <!-- Course -->
            <div class="relative z-0 w-full mb-5 group">
            <select 
                id="course" 
                name="course" 
                required
                class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none appearance-none"
            >
                <option value="" disabled <?= empty($formData['course']) ? 'selected' : '' ?>>Select a course</option>
                <option value="BSIT" <?= ($formData['course'] ?? '') === 'BSIT' ? 'selected' : '' ?>>BS Information Technology</option>
                <option value="BSCS" <?= ($formData['course'] ?? '') === 'BSCS' ? 'selected' : '' ?>>BS Computer Science</option>
                <option value="BSEd" <?= ($formData['course'] ?? '') === 'BSEd' ? 'selected' : '' ?>>BS Education</option>
                <option value="BSBA" <?= ($formData['course'] ?? '') === 'BSBA' ? 'selected' : '' ?>>BS Business Administration</option>
            </select>

            <!-- Personal Info -->
            <h2 class="text-xl font-semibold mt-4 mb-2 text-white">Personal Info</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="firstName" 
                    placeholder="First Name" 
                    value="<?= htmlspecialchars($formData['firstName'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="middleName" 
                    placeholder="Middle Name" 
                    value="<?= htmlspecialchars($formData['middleName'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="lastName" 
                    placeholder="Last Name" 
                    value="<?= htmlspecialchars($formData['lastName'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="suffix" 
                    placeholder="Suffix" 
                    value="<?= htmlspecialchars($formData['suffix'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="relative z-0 w-full mb-5 group col-span-1">
                    <input 
                    type="text" 
                    name="gender" 
                    placeholder="Gender" 
                    value="<?= htmlspecialchars($formData['gender'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group col-span-1">
                    <input 
                    type="text" 
                    name="civilStatus" 
                    placeholder="Civil Status" 
                    value="<?= htmlspecialchars($formData['civilStatus'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group col-span-1">
                    <input 
                    type="date" 
                    name="birthDate" 
                    placeholder="Birthday" 
                    value="<?= htmlspecialchars($formData['birthDate'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group col-span-1">
                    <input 
                    type="text" 
                    name="age" 
                    placeholder="Age" 
                    value="<?= htmlspecialchars($formData['age'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="relative z-0 w-full mb-5 group col-span-3">
                    <input 
                    type="text" 
                    name="address" 
                    placeholder="Address" 
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    value="<?= htmlspecialchars($formData['address'] ?? '') ?>" 
                    required />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="zip" 
                    placeholder="Zip Code" 
                    value="<?= htmlspecialchars($formData['zip'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    required 
                    />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4"> 
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="region" 
                    placeholder="region" 
                    value="<?= htmlspecialchars($formData['region'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="province" 
                    placeholder="Province" 
                    value="<?= htmlspecialchars($formData['province'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="city" 
                    placeholder="Town/Municipality/City" 
                    value="<?= htmlspecialchars($formData['city'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="barangay" 
                    placeholder="Barangay" 
                    value="<?= htmlspecialchars($formData['barangay'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="relative z-0 w-full mb-5 group col-span-1">
                    <input 
                    type="tel" 
                    name="mobile" 
                    placeholder="Mobile Number" 
                    value="<?= htmlspecialchars($formData['mobile'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group col-span-2">
                    <input 
                    type="email" 
                    name="email"
                    placeholder="Email" 
                    value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="religion" 
                    placeholder="Religion" 
                    value="<?= htmlspecialchars($formData['religion'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
            </div>
            <!-- end of personal info -->


            <!-- Education Info -->
            <h2 class="text-xl font-semibold mt-4 mb-2 text-white">Education Info</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="relative z-0 w-full mb-5 group col-span-3">
                    <input 
                    type="text" 
                    name="primarySchool" 
                    placeholder="Primary School" 
                    value="<?= htmlspecialchars($formData['primarySchool'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="number" 
                    name="primaryGradYear" 
                    min="1900" max="2099" 
                    placeholder="Year Graduated" 
                    value="<?= htmlspecialchars($formData['primaryGradYear'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"  
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group col-span-3">
                    <input 
                    type="text" 
                    name="secondarySchool" 
                    placeholder="Secondary School"  value="<?= htmlspecialchars($formData['secondarySchool'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="number" 
                    name="secondaryGradYear" 
                    min="1900" max="2099" 
                    placeholder="Year Graduated" 
                    value="<?= htmlspecialchars($formData['secondaryGradYear'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    required 
                    />
                </div>
            </div>
            <!-- end of educ info -->


            <!-- Parent/Guardian Info -->
            <h2 class="text-xl font-semibold mt-4 mb-2 text-white">Parent/Guardian Info</h2>
                <!-- Father Section -->
                <div class="mb-2 mt-4 border-l-4 border-blue-500 pl-4 col-span-4">
                    <h3 class="text-lg font-semibold text-blue-300 mb-2">Father's Information</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="relative z-0 w-full mb-5 group">
                        <input 
                        type="text" 
                        name="fatherName" 
                        placeholder="Father's Name"  
                        value="<?= htmlspecialchars($formData['fatherName'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        required 
                        />
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input 
                        type="tel" 
                        name="fatherMobile" 
                        placeholder="Father's Mobile Number"  
                        value="<?= htmlspecialchars($formData['fatherMobile'] ?? '') ?>" 
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input 
                        type="text" 
                        name="fatherOccupation" 
                        placeholder="Father's Occupation"  
                        value="<?= htmlspecialchars($formData['fatherOccupation'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                    <div class="relative z-0 w-full mb-5 group col-span-3">
                        <input 
                        type="text" 
                        name="fatherAddress" 
                        placeholder="Father's Address" 
                        value="<?= htmlspecialchars($formData['fatherAddress'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                        />
                    </div>
                </div>
                <!-- Mother Section -->
                <div class="mb-2 mt-8 border-l-4 border-pink-500 pl-4 col-span-4">
                    <h3 class="text-lg font-semibold text-pink-300 mb-2">Mother's Information</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="relative z-0 wfull mb-5 group">
                        <input 
                        type="text" 
                        name="motherName" 
                        placeholder="Mother's Maiden Name" 
                        value="<?= htmlspecialchars($formData['motherName'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                    <div class="relative z-0 wfull mb-5 group">
                        <input 
                        type="tel" 
                        name="motherMobile" 
                        placeholder="Mother's Mobile Number" 
                        value="<?= htmlspecialchars($formData['motherMobile'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                    <div class="relative z-0 wfull mb-5 group">
                        <input 
                        type="text" 
                        name="motherOccupation" 
                        placeholder="Mother's Occupation"  
                        value="<?= htmlspecialchars($formData['motherOccupation'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                    <div class="relative z-0 wfull mb-5 group col-span-3">
                        <input 
                        type="text" 
                        name="motherAddress" 
                        placeholder="Mother's Address" 
                        value="<?= htmlspecialchars($formData['motherAddress'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                        />
                    </div>
                </div>
                <!-- Guardian Section -->
                <div class="mb-2 mt-8 border-l-4 border-green-500 pl-4 col-span-4">
                    <h3 class="text-lg font-semibold text-green-300 mb-2">Guardian's Information</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="relative z-0 w-full mb-5 group">
                        <input 
                        type="text" 
                        name="guardianName" 
                        placeholder="Guardian's Name"  
                        value="<?= htmlspecialchars($formData['guardianName'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                    <div class="relative z-0 wfull mb-5 group">
                        <input 
                        type="tel" 
                        name="guardianMobile" 
                        placeholder="Guardian's Mobile Number" 
                        value="<?= htmlspecialchars($formData['guardianMobile'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                    <div class="relative z-0 wfull mb-5 group">
                        <input type="text" name="guardianOccupation" placeholder="Guardian's Occupation" class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" value="<?= htmlspecialchars($formData['guardianOccupation'] ?? '') ?>"/>
                    </div>
                    <div class="relative z-0 wfull mb-5 group col-span-3">
                        <input 
                        type="text" 
                        name="guardianAddress" 
                        placeholder="Guardian's Address"
                        value="<?= htmlspecialchars($formData['guardianAddress'] ?? '') ?>"
                        class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                        />
                    </div>
                </div>
            <!-- end of info ng anes -->


            <!-- Emergency Contact -->
            <h2 class="text-xl font-semibold mt-4 mb-2 text-white">Emergency Contact</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="relative z-0 w-full mb-5 group">
                    <input 
                    type="text" 
                    name="emergencyName" 
                    placeholder="Emergency Contact Name" 
                    value="<?= htmlspecialchars($formData['emergencyName'] ?? '') ?>" 
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    required 
                    />
                </div>
                <div class="relative z-0 wfull mb-5 group">
                    <input 
                    type="tel" 
                    name="emergencyMobile" 
                    placeholder="Emergency Contact Mobile" 
                    value="<?= htmlspecialchars($formData['emergencyMobile'] ?? '') ?>"
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    required 
                    />
                </div>
                <div class="relative z-0 w-full mb-5 group col-span-2">
                    <input 
                    type="text"
                    name="emergencyRelationship" 
                    placeholder="Relationship to Emergency Contact" 
                    class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" 
                    value="<?= htmlspecialchars($formData['emergencyRelationship'] ?? '') ?>" 
                    required 
                    />
                </div>
            </div>
            <!-- end of emergency contact -->

            <button type="submit" class="mt-4 py-2 px-4 bg-blue-600 font-bold text-white rounded-lg shadow-md hover:bg-blue-500 transition-all duration-200">
                Register
            </button>
            <button type="button" onclick="window.history.back();" class="mt-2 mb-4 py-2 px-4 bg-gray-600 font-bold text-white rounded-lg shadow-md hover:bg-gray-500 transition-all duration-200">
                Back
            </button>
        </form>
        </div>
    </div>
    
    
    <?php if (isset($_GET['status']) && $_GET['status'] === 'invalid' && isset($_GET['msg'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Form Error',
            html: `<?= str_replace("\\n", "<br>", htmlspecialchars($_GET['msg'])) ?>`
        });
    </script>
    <?php endif; ?>

    <?php
        

        if (isset($_GET['status']) && $_GET['status'] === 'invalid' && isset($_GET['msg'])) {
            $msg = htmlspecialchars(urldecode($_GET['msg']));
            $msgLines = explode("\\n", $msg);

            $formatted = "<ul style='text-align:left; color:red;'>";
            foreach ($msgLines as $line) {
                $formatted .= "<li>" . htmlspecialchars($line) . "</li>";
            }
            $formatted .= "</ul>";

            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        html: `$formatted`,
                        confirmButtonText: 'OK'
                    });
                });
            </script>";
        }
    ?>
    </body>
</html>