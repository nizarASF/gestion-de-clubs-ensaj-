<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Club;
use App\Models\ClubMembership;
use App\Models\Event;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Posts de démonstration pour plusieurs clubs, événements, likes,
 * commentaires et adhésions. Peut être relancé sans créer de doublons :
 * php artisan db:seed --class=ExtraDemoSeeder
 */
class ExtraDemoSeeder extends Seeder
{
    public function run(): void
    {
        $bde = User::where('email', 'bde@ensaj.test')->firstOrFail();
        $student = User::where('email', 'etudiant@ensaj.test')->firstOrFail();
        $memberAis = User::where('email', 'membre.ais@ensaj.test')->firstOrFail();
        $memberHack = User::where('email', 'membre.hackademy@ensaj.test')->firstOrFail();

        // [slug du club, titre, texte, auteur, il y a N jours]
        $posts = [
            ['ais', 'Atelier Python pour débutants', "Samedi prochain, on démarre une série d'ateliers Python ouverts à tous les étudiants de CP.\nAmenez votre ordinateur, on s'occupe du reste !", $memberAis, 1],
            ['ais', 'Retour sur la conférence IA & Santé', "Merci aux 120 participants venus écouter nos intervenants sur l'intelligence artificielle appliquée à la santé.\nLes supports sont disponibles auprès du bureau.", $memberAis, 6],
            ['hackademy', 'CTF interne : les inscriptions sont ouvertes', "Notre Capture The Flag annuel revient ! Équipes de 3 à 4 personnes, épreuves de web, crypto et forensic.\nInscriptions auprès du bureau Hackademy avant vendredi.", $memberHack, 2],
            ['hackademy', 'Initiation à Linux', "Session d'initiation au terminal Linux : commandes de base, droits, scripts Bash.\nNiveau débutant, aucune connaissance requise.", $memberHack, 9],
            ['enactus', 'Lancement du projet « Zéro Plastique »', "L'équipe Enactus lance un projet d'entrepreneuriat social pour réduire le plastique sur le campus.\nVous voulez participer ? Contactez-nous !", $bde, 3],
            ['olympics', 'Tournoi de football inter-filières', "Le tournoi de football inter-filières commence le mois prochain.\nChaque filière peut inscrire une équipe de 7 joueurs.", $bde, 4],
            ['tgd', 'Soirée débat : l\'IA va-t-elle remplacer les ingénieurs ?', "The Great Debaters vous invite à une soirée débat ouverte à tous.\nVenez défendre votre point de vue !", $bde, 5],
            ['forum-entreprise', 'Forum Entreprise : appel aux bénévoles', "Le Forum Entreprise recrute des bénévoles pour l'accueil des entreprises partenaires.\nUne belle occasion de développer votre réseau.", $bde, 7],
            ['takafen', 'Exposition photo « Regards sur El Jadida »', "Takafen organise une exposition des plus belles photos prises par les étudiants.\nEnvoyez-nous vos clichés avant la fin du mois.", $bde, 8],
            ['electrica', 'Atelier Arduino', "Initiation à Arduino : LED, capteurs et premiers montages.\nLe matériel est fourni par le club.", $bde, 10],
        ];

        $created = [];
        foreach ($posts as [$slug, $title, $body, $author, $daysAgo]) {
            $club = Club::where('slug', $slug)->first();
            if (! $club) {
                continue;
            }
            $created[$slug][] = Post::firstOrCreate(
                ['club_id' => $club->id, 'title' => $title],
                [
                    'author_id' => $author->id,
                    'body' => $body,
                    'status' => Status::Approved,
                    'published_at' => now()->subDays($daysAgo),
                    'validated_by' => $bde->id,
                    'validated_at' => now()->subDays($daysAgo),
                ]
            );
        }

        // Likes et commentaires sur quelques posts.
        $welcome = Post::where('title', 'Bienvenue au club AIS')->first();
        foreach (array_filter([$welcome, $created['ais'][0] ?? null, $created['hackademy'][0] ?? null]) as $post) {
            foreach ([$student, $memberHack, $bde] as $liker) {
                $post->likes()->firstOrCreate(['user_id' => $liker->id]);
            }
        }
        if ($post = $created['ais'][0] ?? null) {
            $post->comments()->firstOrCreate(['user_id' => $student->id, 'body' => 'Super initiative, je serai là !']);
            $post->comments()->firstOrCreate(['user_id' => $memberAis->id, 'body' => 'Avec plaisir, rendez-vous samedi à 10h salle B12.']);
        }
        if ($post = $created['hackademy'][0] ?? null) {
            $post->comments()->firstOrCreate(['user_id' => $student->id, 'body' => 'Est-ce que les débutants peuvent participer ?']);
            $post->comments()->firstOrCreate(['user_id' => $memberHack->id, 'body' => 'Oui bien sûr, il y aura des épreuves de tous niveaux.']);
        }

        // Événements : [slug, titre, description, lieu, dans N jours, heure, durée (h), statut, auteur]
        $events = [
            ['ais', 'Atelier Python — séance 1', "Variables, conditions et boucles. Apportez votre ordinateur.", 'Salle B12', 5, 10, 2, Status::Approved, $memberAis],
            ['ais', 'Hackathon inter-clubs', "24 heures pour développer une application utile aux étudiants. Prix pour les 3 meilleures équipes.", 'Amphi A', 21, 9, 24, Status::Pending, $memberAis],
            ['hackademy', 'CTF interne 2026', "Capture The Flag par équipes : web, crypto, forensic, reverse.", 'Salle informatique 2', 10, 14, 6, Status::Approved, $memberHack],
            ['olympics', 'Finale du tournoi de football', "Venez encourager les deux équipes finalistes !", 'Terrain de sport ENSAJ', 30, 16, 2, Status::Approved, $bde],
            ['tgd', 'Soirée débat IA', "Débat ouvert : l'IA va-t-elle remplacer les ingénieurs ?", 'Amphi B', 7, 18, 2, Status::Approved, $bde],
            ['forum-entreprise', 'Forum Entreprise ENSAJ', "Rencontrez plus de 30 entreprises partenaires : stages, PFE et premiers emplois.", 'Hall principal', 40, 9, 8, Status::Approved, $bde],
        ];
        foreach ($events as [$slug, $title, $description, $location, $inDays, $hour, $duration, $status, $author]) {
            $club = Club::where('slug', $slug)->first();
            if (! $club || Event::where('club_id', $club->id)->where('title', $title)->exists()) {
                continue;
            }
            $start = now()->addDays($inDays)->setTime($hour, 0);
            $event = $club->events()->make([
                'title' => $title,
                'description' => $description,
                'location' => $location,
                'starts_at' => $start,
                'ends_at' => $start->copy()->addHours($duration),
            ]);
            $event->author_id = $author->id;
            $event->status = $status;
            if ($status === Status::Approved) {
                $event->validated_by = $bde->id;
                $event->validated_at = now();
            }
            $event->save();
        }

        // Adhésions : l'étudiant est adhérent d'AIS et a une demande en attente chez Hackademy.
        foreach ([['ais', Status::Approved, $memberAis], ['hackademy', Status::Pending, null]] as [$slug, $status, $decider]) {
            $club = Club::where('slug', $slug)->first();
            if (! $club) {
                continue;
            }
            $membership = ClubMembership::firstOrNew(['club_id' => $club->id, 'user_id' => $student->id]);
            if ($membership->exists) {
                continue;
            }
            $membership->motivation = 'Je suis passionné(e) par les activités du club et je souhaite y participer.';
            $membership->status = $status;
            $membership->decided_by = $decider?->id;
            $membership->decided_at = $decider ? now()->subDay() : null;
            $membership->save();
        }
    }
}
