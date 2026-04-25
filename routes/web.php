<?php

$router->get('/', 'AuthController@showLogin');
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

$router->get('/dashboard', 'DashboardController@index');

$router->get('/students', 'StudentController@index');
$router->get('/students/create', 'StudentController@create');
$router->post('/students/store', 'StudentController@store');
$router->get('/students/edit', 'StudentController@edit');
$router->post('/students/update', 'StudentController@update');
$router->get('/students/show', 'StudentController@show');


$router->get('/staff', 'StaffController@index');
$router->get('/staff/create', 'StaffController@create');
$router->post('/staff/store', 'StaffController@store');
$router->get('/staff/edit', 'StaffController@edit');
$router->post('/staff/update', 'StaffController@update');
$router->get('/staff/show', 'StaffController@show');

$router->get('/parents', 'ParentController@index');
$router->get('/parents/create', 'ParentController@create');
$router->post('/parents/store', 'ParentController@store');
$router->get('/parents/edit', 'ParentController@edit');
$router->post('/parents/update', 'ParentController@update');
$router->get('/parents/show', 'ParentController@show');

$router->get('/academics', 'AcademicController@index');

$router->get('/academics/class-levels', 'AcademicController@classLevels');
$router->get('/academics/class-levels/create', 'AcademicController@createClassLevel');
$router->post('/academics/class-levels/store', 'AcademicController@storeClassLevel');
$router->get('/academics/class-levels/edit', 'AcademicController@editClassLevel');
$router->post('/academics/class-levels/update', 'AcademicController@updateClassLevel');

$router->get('/academics/class-arms', 'AcademicController@classArms');
$router->get('/academics/class-arms/create', 'AcademicController@createClassArm');
$router->post('/academics/class-arms/store', 'AcademicController@storeClassArm');
$router->get('/academics/class-arms/edit', 'AcademicController@editClassArm');
$router->post('/academics/class-arms/update', 'AcademicController@updateClassArm');

$router->get('/academics/subjects', 'AcademicController@subjects');
$router->get('/academics/subjects/create', 'AcademicController@createSubject');
$router->post('/academics/subjects/store', 'AcademicController@storeSubject');
$router->get('/academics/subjects/edit', 'AcademicController@editSubject');
$router->post('/academics/subjects/update', 'AcademicController@updateSubject');

$router->get('/academics/class-subjects', 'AcademicController@classSubjects');
$router->get('/academics/class-subjects/create', 'AcademicController@createClassSubject');
$router->post('/academics/class-subjects/store', 'AcademicController@storeClassSubject');

$router->get('/academics/teacher-assignments', 'AcademicController@teacherAssignments');
$router->get('/academics/teacher-assignments/create', 'AcademicController@createTeacherAssignment');
$router->post('/academics/teacher-assignments/store', 'AcademicController@storeTeacherAssignment');

$router->get('/academics/assessment-components', 'AcademicController@assessmentComponents');
$router->get('/academics/assessment-components/create', 'AcademicController@createAssessmentComponent');
$router->post('/academics/assessment-components/store', 'AcademicController@storeAssessmentComponent');
$router->get('/academics/assessment-components/edit', 'AcademicController@editAssessmentComponent');
$router->post('/academics/assessment-components/update', 'AcademicController@updateAssessmentComponent');

$router->get('/academics/term-assessment-configs', 'AcademicController@termAssessmentConfigs');
$router->get('/academics/term-assessment-configs/create', 'AcademicController@createTermAssessmentConfig');
$router->post('/academics/term-assessment-configs/store', 'AcademicController@storeTermAssessmentConfig');

$router->get('/academics/student-subject-registrations', 'AcademicController@studentSubjectRegistrations');
$router->get('/academics/student-subject-registrations/create', 'AcademicController@createStudentSubjectRegistration');
$router->post('/academics/student-subject-registrations/store', 'AcademicController@storeStudentSubjectRegistration');

$router->get('/academics/score-entry', 'AcademicController@scoreEntry');
$router->post('/academics/score-entry/store', 'AcademicController@storeScoreEntry');
$router->get('/academics/scores', 'AcademicController@scores');

$router->get('/academics/results', 'AcademicController@results');
$router->get('/academics/results/compute', 'AcademicController@computeResults');
$router->get('/academics/results/sheet', 'AcademicController@resultSheet');
$router->get('/academics/results/report-card', 'AcademicController@reportCard');

$router->get('/academics/result-comments', 'AcademicController@resultComments');
$router->get('/academics/result-comments/create', 'AcademicController@createResultComment');
$router->post('/academics/result-comments/store', 'AcademicController@storeResultComment');

$router->get('/academics/behavior-ratings', 'AcademicController@behaviorRatings');
$router->get('/academics/behavior-ratings/create', 'AcademicController@createBehaviorRating');
$router->post('/academics/behavior-ratings/store', 'AcademicController@storeBehaviorRating');
$router->get('/academics/results/report-card-print', 'AcademicController@reportCardPrint');