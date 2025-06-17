<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Post;
use App\Models\ItemPost;
use App\Models\Video;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use DB;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            "username"=>"Rosie",
            "email"=>"chaeng@email.com",
            "password"=>"00000000",
        ]);
        User::create([
            "username"=>"Sooyah",
            "email"=>"sooyah@email.com",
            "password"=>"00000000",
        ]);
        User::create([
            "username"=>"Ruby",
            "email"=>"ruby@email.com",
            "password"=>"00000000",
        ]);
        User::create([
            "username"=>"Lili",
            "email"=>"Lili@email.com",
            "password"=>"00000000",
        ]);
        
        UserProfile::create([
            "user_id"=>1,
            "first_name"=>"Chaeyoung",
            "last_name"=>"Park",
            "birth_date"=>"1997-02-11",
            "profile_picture"=>"https://images.gmanews.tv/webpics/2024/12/rose(2)_2024_12_06_11_49_22.jpg",
            "cover"=>"https://i8.amplience.net/i/naras/ROSE-Press-Photo-2024-Credit-Kenneth-Cappello",
            "bio"=>"Always my number ones<3",
            "nickname"=>"Chipmunk",
        ]);
        UserProfile::create([
            "user_id"=>2,
            "first_name"=>"Jisoo",
            "last_name"=>"Kim",
            "birth_date"=>"1995-01-03",
            "profile_picture"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQq9jmDdE5SHotVudQHzP5gmwiMxQvqKZkmCA&s",
            "cover"=>"https://kpoplife.com/wp-content/uploads/2025/01/newtopia-poster.png",
            "bio"=>"If I werent a singer… Id be rich anyway.",
            "nickname"=>"JisooTurtleRabbitKim",
        ]);
        UserProfile::create([
            "user_id"=>3,
            "first_name"=>"Jennie",
            "last_name"=>"Kim",
            "birth_date"=>"1996-01-16",
            "profile_picture"=>"https://pbs.twimg.com/media/FOr_Qr-WYAwUwt7.jpg:large",
            "cover"=>"https://static.wikia.nocookie.net/kpop/images/9/98/Jennie_Like_Jennie_concept_photo_2.png/revision/latest?cb=20250305152410",
            "bio"=>"Life’s too short to not eat cake… and then regret it immediately.",
            "nickname"=>"Nini",
        ]);
        UserProfile::create([
            "user_id"=>4,
            "first_name"=>"Lalisa",
            "last_name"=>"Manoban",
            "birth_date"=>"1997-03-27",
            "profile_picture"=>"https://i.scdn.co/image/ab6761610000e5eb5cd3b3af8b72e32be78571ec",
            "cover"=>"https://i.pinimg.com/474x/22/de/a5/22dea58da3eb864a4f003812cdd0d703.jpg",
            "bio"=>"AlTER EGO",
            "nickname"=>"cutie",
        ]);


        for ($i = 1; $i < 11; $i++) {
            Post::create([
                'created_by' => rand(1, 4), 
                'description' => 'Post numba' . $i,
                'deleted_at' => null,
            ]);
        };

        Post::create([
            'created_by' => 3, 
            'description' => "Who are u people",
        ]);
        Post::create([
            'created_by' => 1, 
            'description' => "Let's do it unnie",
        ]);
        Post::create([
            'created_by' => 4, 
            'description' => 'Nope, Im busy',
        ]);
        Post::create([
            'created_by' =>2, 
            'description' => 'You guys lets do come back',
        ]);
        Post::create([
            'created_by' =>2, 
            'description' => 'Bugs..bugss...bugss...',
        ]);






        Video::create([
            "title"=>"cat doing cat stuff",
            "url"=>"https://youtu.be/YjDKzPo51V0?si=_yCOHPosZUI0pEW5",
            "thumbnail"=>"https://d9seco0wfq8yu.cloudfront.net/thumb/maker/OzMpir5alK.jpeg"
        ]);
        Video::create([
            "title"=>"The Amazing Video",
            "url"=>"https://youtu.be/5XDG75LPXqE?si=mxD0SPM9xhIrpprw",
            "thumbnail"=>"https://i.ytimg.com/vi/3E-bSvr3hN8/maxresdefault.jpg"
        ]);
        Video::create([
            "title"=>"Cinderella at 11:59",
            "url"=>"https://www.facebook.com/share/v/198h4HdZC1/",
            "thumbnail"=>"https://i.pinimg.com/564x/65/96/35/659635006d83065151c7977eed7cc1f9.jpg"
        ]);
        Video::create([
            "title"=>"NOT a baby",
            "url"=>"https://www.facebook.com/share/r/1Dy3iRP2Nu/",
            "thumbnail"=>"https://i.imgflip.com/15qpo6.jpg?a484176"
        ]);
        Video::create([
            "title"=>"fired in 10 seconds or less",
            "url"=>"https://youtu.be/lZwgDLZ8qsk?si=FV5xvrsXRyXtWatq",
            "thumbnail"=>"https://www.bikesrepublic.com/wp-content/uploads/2021/01/Damn-meme.jpg"
        ]);
        Video::create([
            "title"=>"Casual",
            "url"=>"https://youtu.be/_4BBA8y3DPc?si=eASdB9Lqa6HnqSEk",
            "thumbnail"=>"https://i.ytimg.com/vi/_4BBA8y3DPc/maxresdefault.jpg"
        ]);
        Video::create([
            "title"=>"ExtraL out now Blinks!",
            "url"=>"https://youtu.be/eWAdpUyzCkI?si=oWZosxlds6JZyz0M",
            "thumbnail"=>"https://i0.wp.com/colorcodedlyrics.com/wp-content/uploads/2025/02/jennie-doechii-extral.jpg?fit=600%2C600&ssl=1"
        ]);
        Video::create([
            "title"=>"Para sa mga di nakikinig!",
            "url"=>"https://youtu.be/S2D2yMrK7VU?si=WFjKbqUdEiJm9QLP",
            "thumbnail"=>"https://media.makeameme.org/created/thats-amazing-fab7be5e5f.jpg"
        ]);
        Video::create([
            "title"=>"1 minute tanggal problema",
            "url"=>"https://www.facebook.com/share/r/1Da9tsBMBL/",
            "thumbnail"=>"https://i.pinimg.com/474x/5b/f0/a0/5bf0a0db3571f2b7ebdbb37fdb38e799.jpg"
        ]);
        Video::create([
            "title"=>"Hee Hee",
            "url"=>"https://youtube.com/shorts/Im0daKZ064I?si=9AA5heIOU6Mc4MZZ",
            "thumbnail"=>"https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcT_mQIsFl0a1EiWqZ7hqMoa41Zx6QIEcvxrNOk3WAlUIoLBw6mBjX0BksgB5xbT_DC6cM_p_h-r1e-36-E"
        ]);

        for ($i = 1; $i < 11; $i++) {
            ItemPost::create([
                'post_id' => $i, 
                'media_type' =>'video',
                'media_id' =>$i
            ]);
        }


        DB::table('oauth_clients')->insert([
            'user_id' => 0, 
            'name' => 'Personal Access Client',
            'secret' => Str::random(40),
            'provider' => 'users',
            'redirect' => 'http://localhost',
            'personal_access_client' => true,
            'password_client' => false,
            'revoked' => false,
        ]);       
        DB::table('oauth_clients')->insert([
            'user_id' => 0, 
            'name' => 'Password Grant Client',
            'secret' => Str::random(40),
            'provider' => 'users',
            'redirect' => 'http://localhost',
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false,
        ]);
        DB::table('oauth_personal_access_clients')->insert([
            'id' => 1, 
            'client_id' => 1,
        ]);

    }
}
