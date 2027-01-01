<?php

use App\Http\Controllers\ClubTrombinoscopeController;
use App\Livewire\Activities\ArchivedActivities;
use App\Livewire\Activities\CreateActivity;
use App\Livewire\Activities\EditActivity;
use App\Livewire\Activities\IndexActivity;
use App\Livewire\Activities\IndexValidation;
use App\Livewire\Activities\MyActivities;
use App\Livewire\Activities\ShowActivity;
use App\Livewire\Calendar\IndexCalendar;
use App\Livewire\Reservations\CancelReservation;
use App\Livewire\Reservations\CreateReservation;
use App\Livewire\Reservations\EditReservation;
use App\Livewire\Reservations\IndexReservation;
use App\Livewire\Reservations\IndexReservationValidation;
use App\Livewire\Auth\AcceptInvitation;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\NewPassword;
use App\Livewire\Auth\PasswordUpdated;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\VerifyEmail;
use App\Livewire\Clubs\ClubMandateHistory;
use App\Livewire\Clubs\ClubMembers;
use App\Livewire\Clubs\ClubMembershipRequests;
use App\Livewire\Clubs\ClubOfficeMember;
use App\Livewire\Clubs\CreateClub;
use App\Livewire\Clubs\EditClub;
use App\Livewire\Clubs\IndexClub;
use App\Livewire\Clubs\ShowClub;
use App\Livewire\Dashboard;
use App\Livewire\Positions\CreatePosition;
use App\Livewire\Positions\EditPosition;
use App\Livewire\Positions\IndexPosition;
use App\Livewire\Positions\ManagePositionPermissions;
use App\Livewire\Profile\EditProfile;
use App\Livewire\Roles\CreateRole;
use App\Livewire\Roles\EditRole;
use App\Livewire\Roles\IndexRole;
use App\Livewire\Roles\ManageRolePermissions;
use App\Livewire\Users\EditUser;
use App\Livewire\Users\ShowUser;
use App\Livewire\Users\TrashedUsers;
use App\Livewire\Users\UserIndex;
use App\Livewire\Filieres\IndexFiliere;
use App\Livewire\Salles\CreateSalle;
use App\Livewire\Salles\EditSalle;
use App\Livewire\Salles\IndexSalle;
use App\Livewire\Salles\ShowSalle;
use App\Models\Activity;
use App\Models\Club;
use App\Models\Filiere;
use App\Models\Position;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/new-password/{token}', NewPassword::class)->name('password.reset');
    Route::get('/password-updated', PasswordUpdated::class)->name('password.updated');
    Route::get('/invitation/{token}', AcceptInvitation::class)
        ->middleware('throttle:invitation-accept')
        ->name('invitation.accept');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', VerifyEmail::class)->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()
            ->route('dashboard')
            ->with('verified', 'Votre adresse e-mail a bien été vérifiée.');
    })->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    })->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'active', 'verified'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/profile', EditProfile::class)->name('profile');

    Route::get('/clubs', IndexClub::class)
        ->middleware('can:viewAny,'.Club::class)
        ->name('clubs.index');
    Route::get('/clubs/create', CreateClub::class)
        ->middleware('can:create,'.Club::class)
        ->name('clubs.create');
    Route::get('/clubs/{club}/members', ClubMembers::class)
        ->middleware('can:viewMembers,club')
        ->name('clubs.members');
    Route::get('/clubs/{club}/trombinoscope', ClubTrombinoscopeController::class)
        ->middleware('can:generateTrombinoscope,club')
        ->name('clubs.trombinoscope');
    Route::get('/clubs/{club}/office', ClubOfficeMember::class)
        ->middleware('can:viewOffice,club')
        ->name('clubs.office');
    Route::get('/clubs/{club}/mandates/history', ClubMandateHistory::class)
        ->middleware('can:viewMandateHistory,club')
        ->name('clubs.mandates.history');
    Route::get('/clubs/{club}/requests', ClubMembershipRequests::class)
        ->middleware('can:viewMembershipRequests,club')
        ->name('clubs.requests');
    Route::get('/clubs/{club}', ShowClub::class)
        ->middleware('can:view,club')
        ->name('clubs.show');
    Route::get('/clubs/{club}/edit', EditClub::class)
        ->middleware('can:update,club')
        ->name('clubs.edit');

    Route::get('/activities', IndexActivity::class)
        ->middleware('can:viewAny,'.Activity::class)
        ->name('activities.index');
    Route::get('/calendar', IndexCalendar::class)
        ->middleware('can:viewAny,'.Activity::class)
        ->name('calendar.index');
    Route::get('/activities/create', CreateActivity::class)
        ->middleware('can:create,'.Activity::class)
        ->name('activities.create');
    Route::get('/activities/mine', MyActivities::class)
        ->middleware('can:create,'.Activity::class)
        ->name('activities.mine');
    Route::get('/activities/archived', ArchivedActivities::class)
        ->middleware('can:viewArchived,'.Activity::class)
        ->name('activities.archived');
    Route::get('/activities/validations', IndexValidation::class)
        ->middleware('can:viewValidation,'.Activity::class)
        ->name('activities.validations');
    Route::get('/activities/{activity}', ShowActivity::class)
        ->middleware('can:view,activity')
        ->name('activities.show');
    Route::get('/activities/{activity}/participants', \App\Livewire\Activities\ActivityParticipants::class)
        ->middleware('can:viewParticipants,activity')
        ->name('activities.participants');
    Route::get('/activities/{activity}/edit', EditActivity::class)
        ->middleware('can:update,activity')
        ->name('activities.edit');

    Route::get('/filieres', IndexFiliere::class)
        ->middleware('can:viewAny,'.Filiere::class)
        ->name('filieres.index');

    Route::get('/salles', IndexSalle::class)
        ->middleware('can:viewAny,'.Salle::class)
        ->name('salles.index');
    Route::get('/salles/create', CreateSalle::class)
        ->middleware('can:create,'.Salle::class)
        ->name('salles.create');
    Route::get('/salles/{salle}', ShowSalle::class)
        ->middleware('can:view,salle')
        ->name('salles.show');
    Route::get('/salles/{salle}/edit', EditSalle::class)
        ->middleware('can:update,salle')
        ->name('salles.edit');

    Route::get('/reservations/create/{activity?}', CreateReservation::class)
        ->middleware('can:create,'.Reservation::class)
        ->name('reservations.create');
    Route::get('/reservations/validations', IndexReservationValidation::class)
        ->middleware('can:viewValidation,'.Reservation::class)
        ->name('reservations.validations');
    Route::get('/reservations', IndexReservation::class)
        ->middleware('can:viewAny,'.Reservation::class)
        ->name('reservations.index');
    Route::get('/reservations/{reservation}/edit', EditReservation::class)
        ->middleware('can:update,reservation')
        ->name('reservations.edit');

    Route::get('/users', UserIndex::class)
        ->middleware('can:viewAny,'.User::class)
        ->name('users.index');
    Route::get('/users/trash', TrashedUsers::class)
        ->middleware('can:viewAny,'.User::class)
        ->name('users.trash');
    Route::get('/users/{user}', ShowUser::class)
        ->middleware('can:view,user')
        ->name('users.show');
    Route::get('/users/{user}/edit', EditUser::class)
        ->middleware('can:update,user')
        ->name('users.edit');

    Route::get('/positions', IndexPosition::class)
        ->middleware('can:viewAny,'.Position::class)
        ->name('positions.index');
    Route::get('/positions/create', CreatePosition::class)
        ->middleware('can:create,'.Position::class)
        ->name('positions.create');
    Route::get('/positions/{position}/edit', EditPosition::class)
        ->middleware('can:update,position')
        ->name('positions.edit');
    Route::get('/positions/{position}/permissions', ManagePositionPermissions::class)
        ->middleware('can:view,position')
        ->name('positions.permissions');

    Route::get('/roles', IndexRole::class)
        ->middleware('can:viewAny,'.Role::class)
        ->name('roles.index');
    Route::get('/roles/create', CreateRole::class)
        ->middleware('can:create,'.Role::class)
        ->name('roles.create');
    Route::get('/roles/{role}/edit', EditRole::class)
        ->middleware('can:update,role')
        ->name('roles.edit');
    Route::get('/roles/{role}/permissions', ManageRolePermissions::class)
        ->middleware('can:view,role')
        ->name('roles.permissions');
});
