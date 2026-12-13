<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Parcours;
use App\Models\PortfolioSettings;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $parcours = Parcours::orderBy('ordre')->get();
        $experiences = Experience::orderByDesc('id')->get();
        $projets = Projet::latest()->get();
        $settings = PortfolioSettings::query()->firstOrFail();

        return view('portfolio', compact('parcours', 'experiences', 'projets', 'settings'));
    }

    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'sujet' => ['required', 'string', 'max:150'],
            'contenu' => ['required', 'string', 'max:5000'],
        ]);

        $recipient = PortfolioSettings::query()->value('contact_email');
        if (!is_string($recipient) || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
            return redirect()->to(route('portfolio').'#contact')
                ->withInput()
                ->with('error', 'Le formulaire e-mail n’est pas encore configuré. Réessayez plus tard.');
        }

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return redirect()->to(route('portfolio').'#contact')
                ->withInput()
                ->with('error', 'Le service d’envoi d’e-mails n’est pas configuré. Réessayez plus tard.');
        }

        try {
            Mail::to($recipient)->send(new ContactMessageMail($validated));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->to(route('portfolio').'#contact')
                ->withInput()
                ->with('error', 'Le message n’a pas pu être envoyé. Veuillez réessayer plus tard.');
        }

        Message::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'sujet' => $validated['sujet'],
            'contenu' => $validated['contenu'],
        ]);

        return redirect()->to(route('portfolio').'#contact')
            ->with('success', 'Votre message a bien été envoyé.');
    }
}
