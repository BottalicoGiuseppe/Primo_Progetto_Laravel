<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HeroController extends Controller
{
    private $hero = [
        [
            'id' => 1,
            'name' => 'Batman',
            'alias' => 'Bruce Wayne',
            'image' => 'https://upload.wikimedia.org/wikipedia/en/8/87/Batman_DC_Comics.png',
            'description' => 'Il Cavaliere Oscuro di Gotham City, simbolo di giustizia e vendetta.'
        ],
        [
            'id' => 2,
            'name' => 'Superman',
            'alias' => 'Clark Kent',
            'image' => 'https://upload.wikimedia.org/wikipedia/en/3/35/Supermanflying.png',
            'description' => 'L’Uomo d’Acciaio, simbolo di speranza e verità.'
        ],
        [
            'id' => 3,
            'name' => 'Wonder Woman',
            'alias' => 'Diana Prince',
            'image' => 'https://static.wikia.nocookie.net/marvel_dc/images/c/cc/Wonder_Woman_Vol_5_4_Textless.jpg/revision/latest?cb=20160810132845',
            'description' => 'Guerriera amazzone e dea della verità, ambasciatrice di pace e giustizia.'
        ],
        [
            'id' => 4,
            'name' => 'The Flash',
            'alias' => 'Barry Allen',
            'image' => 'https://cdn1.bigcommerce.com/n-ou1isn/ydriczk/products/87964/images/89908/The-Flash-DC-Comics-Lifesize-Cardboard-Cutout-available-now-at-starstills__31957.1474976928.1280.1280.jpg?c=2',
            'description' => 'L’uomo più veloce del mondo, in grado di correre oltre i limiti dello spazio e del tempo.'
        ],
        [
            'id' => 5,
            'name' => 'Aquaman',
            'alias' => 'Arthur Curry',
            'image' => 'https://i.etsystatic.com/16559376/r/il/5e9fbc/3972613256/il_fullxfull.3972613256_4fld.jpg',
            'description' => 'Re di Atlantide, capace di comunicare con le creature marine e dominare gli oceani.'
        ],
        [
            'id' => 6,
            'name' => 'Cyborg',
            'alias' => 'Victor Stone',
            'image' => 'https://lh3.googleusercontent.com/proxy/ev0KauGBrwOY0P7FLN5khXf8IW1-1WKsYMu1_G9exwzgqHTpp_jbnO7PLvxkMHm-TjgsSBQ7dmWZPmQN9sQ6d-XRFudqV_ohOLciFs-OSU7pLGCcMVbSmWAlesFQJH83Og',
            'description' => 'Metà uomo e metà macchina, un genio tecnologico al servizio della giustizia.'
        ],
        [
            'id' => 7,
            'name' => 'Green Lantern',
            'alias' => 'Hal Jordan',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQddbtypM5njmH24GM3WO_n6ucYHuVQevYh_g&s',
            'description' => 'Un eroe intergalattico che usa la forza di volontà per creare qualsiasi cosa con il suo anello.'
        ],
        [
            'id' => 8,
            'name' => 'Harley Quinn',
            'alias' => 'Harleen Quinzel',
            'image' => 'https://static.wikia.nocookie.net/marvel_dc/images/d/d7/Harley_Quinn_Vol_3_43_Textless.jpg/revision/latest?cb=20180606142800',
            'description' => 'L’anti-eroina folle e imprevedibile, ex psichiatra e alleata del Joker.'
        ],
        [
            'id' => 9,
            'name' => 'Joker',
            'alias' => 'Sconosciuto',
            'image' => 'https://upload.wikimedia.org/wikipedia/en/9/98/Joker_%28DC_Comics_character%29.jpg',
            'description' => 'Il Principe del Crimine, nemesi eterna di Batman, maestro del caos e dell’anarchia.'
        ],
        [
            'id' => 10,
            'name' => 'Catwoman',
            'alias' => 'Selina Kyle',
            'image' => 'https://static.wikia.nocookie.net/marvel_dc/images/7/7a/Catwoman_0007.jpg/revision/latest?cb=20110523151257',
            'description' => 'Abile ladra e maestra dell’inganno, vive nel confine tra eroismo e criminalità.'
        ],
    ];

    public function index()
    {
        return view('hero.index', ['hero' => $this->hero]);
    }

    public function show($id)
    {
        $hero = collect($this->hero)->firstWhere('id', $id);

        if (!$hero) {
            abort(404);
        }

        return view('hero.show', compact('hero'));
    }
}
