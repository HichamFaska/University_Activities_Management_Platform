<x-mail::message>
# Bonjour {{ $user->first_name }},

Un compte a été créé pour vous sur **N7 Activities** par l'administration.

Pour l'activer et choisir votre mot de passe, cliquez sur le bouton ci-dessous :

<x-mail::button :url="$invitationUrl" color="primary">
    Définir mon mot de passe
</x-mail::button>

Ce lien est à usage unique et a une durée de validité limitée. Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet e-mail.

Cordialement,

**L'équipe N7 Activities**
</x-mail::message>
