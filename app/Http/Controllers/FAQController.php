<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FAQController extends Controller
{
    /**
     * Afficher la page FAQ
     */
    public function index()
    {
        $categories = $this->getFAQData();
        $popularQuestions = $this->popularQuestions();

        return view('client.faq.index', compact('categories', 'popularQuestions'));
    }

    /**
     * API pour récupérer les FAQ (optionnel pour AJAX)
     */
    public function apiIndex()
    {
        return response()->json([
            'categories' => $this->getFAQData(),
            'popular' => $this->popularQuestions(),
        ]);
    }

    /**
     * Recherche dans les FAQ
     */
    public function search(Request $request)
    {
        $searchTerm = (string) $request->input('q', '');
        $results = [];

        foreach ($this->getFAQData() as $category) {
            foreach ($category['questions'] as $faq) {
                if ($searchTerm === '' ||
                    stripos($faq['question'], $searchTerm) !== false ||
                    stripos(strip_tags($faq['answer']), $searchTerm) !== false) {
                    $results[] = [
                        'category' => $category['title'],
                        'question' => $faq['question'],
                        'answer' => $faq['answer'],
                        'category_id' => $category['id'],
                    ];
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'count' => count($results),
                'results' => $results,
            ]);
        }

        return redirect()->route('faq');
    }

    private function popularQuestions(): array
    {
        return [
            'Comment se passe le paiement ?',
            'Dois-je créer un compte pour commander ?',
            'Combien coûte la livraison ?',
            'Comment être prévenu quand un produit revient en stock ?',
        ];
    }

    /**
     * Questions et réponses de la boutique buyhere.
     * Modifiez le texte ici : la page et la recherche se mettent à jour toutes seules.
     */
    private function getFAQData(): array
    {
        $whatsapp = 'https://wa.me/' . config('shop.whatsapp');
        $maxQty = (int) config('shop.max_quantity_per_item', 10);

        return [
            [
                'id' => 'commander',
                'title' => 'Commander',
                'icon' => 'fa-cart-shopping',
                'questions' => [
                    [
                        'question' => 'Dois-je créer un compte pour commander ?',
                        'answer' => 'Non. Ajoutez vos produits au panier puis indiquez votre nom, votre téléphone et votre adresse. '
                            . 'Un compte reste utile pour retrouver toutes vos commandes et télécharger vos factures au même endroit.',
                        'expanded' => true,
                    ],
                    [
                        'question' => 'Combien d\'exemplaires d\'un même produit puis-je commander ?',
                        'answer' => "Jusqu'à {$maxQty} exemplaires par produit et par commande, dans la limite du stock. "
                            . 'Pour un achat en plus grande quantité (entreprise, revendeur), <a href="' . $whatsapp . '" target="_blank" rel="noopener">écrivez-nous sur WhatsApp</a>.',
                        'expanded' => false,
                    ],
                    [
                        'question' => 'Comment savoir si un accessoire est compatible avec mon téléphone ou ma voiture ?',
                        'answer' => 'Regardez l\'onglet « Caractéristiques » de la fiche produit. En cas de doute, envoyez-nous la marque et le modèle exact de votre appareil sur '
                            . '<a href="' . $whatsapp . '" target="_blank" rel="noopener">WhatsApp</a> : on vérifie avant que vous commandiez.',
                        'expanded' => false,
                    ],
                    [
                        'question' => 'Comment être prévenu quand un produit revient en stock ?',
                        'answer' => 'Sur la fiche d\'un produit épuisé ou marqué « Bientôt », remplissez le bloc « On vous prévient ? » avec votre email, votre numéro WhatsApp ou les deux. '
                            . 'Dès qu\'il est disponible, vous recevez un message avec le lien pour le commander. Chaque email contient un lien pour annuler l\'alerte.',
                        'expanded' => false,
                    ],
                ],
            ],
            [
                'id' => 'paiement',
                'title' => 'Paiement',
                'icon' => 'fa-hand-holding-dollar',
                'questions' => [
                    [
                        'question' => 'Comment se passe le paiement ?',
                        'answer' => 'Vous payez à la livraison, quand le produit est entre vos mains. Aucun paiement en ligne n\'est demandé sur le site.',
                        'expanded' => true,
                    ],
                    [
                        'question' => 'Puis-je obtenir une facture ?',
                        'answer' => 'Oui. Une facture PDF est disponible depuis la page de confirmation de commande et, si vous avez un compte, dans « Mes commandes ».',
                        'expanded' => false,
                    ],
                ],
            ],
            [
                'id' => 'livraison',
                'title' => 'Livraison et suivi',
                'icon' => 'fa-truck-fast',
                'questions' => [
                    [
                        'question' => 'Combien coûte la livraison ?',
                        'answer' => 'Les frais de livraison sont affichés dans le panier avant de valider. S\'ils dépendent de votre quartier, ils vous sont confirmés par téléphone avant l\'envoi.',
                        'expanded' => true,
                    ],
                    [
                        'question' => 'Que se passe-t-il après ma commande ?',
                        'answer' => 'Notre équipe vous appelle au numéro indiqué pour confirmer la commande, l\'adresse et le moment de livraison.',
                        'expanded' => false,
                    ],
                    [
                        'question' => 'Comment suivre ma commande ?',
                        'answer' => 'Avec un compte, ouvrez <a href="' . route('profile.index') . '">Mes commandes</a> pour voir le statut à jour. '
                            . 'Sans compte, envoyez-nous votre numéro de commande sur <a href="' . $whatsapp . '" target="_blank" rel="noopener">WhatsApp</a>.',
                        'expanded' => false,
                    ],
                    [
                        'question' => 'Puis-je annuler ma commande ?',
                        'answer' => 'Oui, tant qu\'elle est encore « en attente ». Depuis Mes commandes, ouvrez la commande et choisissez « Annuler ». '
                            . 'Si elle est déjà en préparation, contactez-nous rapidement.',
                        'expanded' => false,
                    ],
                ],
            ],
            [
                'id' => 'apres-achat',
                'title' => 'Après l\'achat',
                'icon' => 'fa-screwdriver-wrench',
                'questions' => [
                    [
                        'question' => 'Un produit reçu ne fonctionne pas ou ne convient pas. Que faire ?',
                        'answer' => 'Écrivez-nous sur <a href="' . $whatsapp . '" target="_blank" rel="noopener">WhatsApp</a> avec votre numéro de commande, '
                            . 'une description du problème et, si possible, une photo ou une courte vidéo. On revient vers vous avec une solution.',
                        'expanded' => true,
                    ],
                    [
                        'question' => 'Quelles sont vos conditions de retour ?',
                        'answer' => 'Elles sont détaillées dans nos <a href="' . route('terms.of.use') . '">conditions d\'utilisation</a>.',
                        'expanded' => false,
                    ],
                ],
            ],
        ];
    }
}
