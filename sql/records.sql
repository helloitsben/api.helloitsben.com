DELIMITER ;


INSERT INTO site_posts (ID, post_title, post_content, post_type, menu_order) VALUES
(1, 'Ben'                            , '<img src="https://s.helloitsben.com/img/ben_profile.jpg" alt="Profile picture of Ben at the beach." class="img-left"> Hello, it''s Ben! Welcome to my little corner on the internet, most people know me as a Software Engineer, but I am also a Music Nerd and Photographer. Sometimes I popup on {{Twitch}} once in a while to stream DJ sets, edit photos or code some pet projects.'    , 'about'       , 1),
(2, 'Professional Experience'        , 'I''ve spent over 15 years of my professional career architecting full-stack web applications and web services for the mortgage industry. Out of all those years writing code and learning different systems, the one thing I really loved about it my career was mentoring new engineers and passing my knowlege on to them. Knowledge is power! For more information about my professional background, please feel free to explore my {{LinkedIn}} profile.'      , 'experience'       , 1),
(3, 'Half-Marathoner'                , '<img src="https://s.helloitsben.com/img/lbm_thm.jpg" alt="Picture of Ben showing his 2026 Long Beach Half-Marathon medal." class="img-left">I started running in 2016 as part of my journey to staying healthy both physically and mentally. It turned into a healthy obsession and served as a mental reset from the computer screen. Living near the beach probably contributed to this hobby. There''s something about salt air and sunshine that makes me feel good. Since I started, I ran multiple races with <a href="https//www.rundisney.com" target="_blank">Run Disney</a> at Disneyland and Walt Disney World. Eventually I started participating in local timed races and fun runs. When the pandemic hit, I did mostly solo runs at the beach. As of recently, I started running in the Long Beach Half-Marathon with the goal of eventually running a full 26.2 mile marathon at Long Beach, Honolulu Marathon and New York Marathon at some point.'       , 'hobby'       , 1),
(4, 'Portrait and Dance Photographer', '<img src="https://s.helloitsben.com/img/ben_cam_thm.jpg" alt="Picture of ben with his camera" class="img-left">Freezing moments in time is one of the things I love about photography. I first got into the hobby while taking photos of my friends in my car club. Fast forward to 2017 when I decided to bring my DSLR to Disneyland to capture pictures of friends dancing in the parade and the various shows. It was at that moment that I realized I have a passion for capturing dance and portraits. Check out my {{Flickr}} and {{Foto}} accounts to explore my photography.'       , 'hobby'       , 2),
(5, 'Music Nerd'                     , '<img src="https://s.helloitsben.com/img/ben_dj_thm.jpg" alt="Picture of ben DJing" class="img-left">Growing up, I was facinated with the DJ culture of the late 90s and started DJing in high school while at the same time, spending all my money collecting vinyl records. When I got to college , I worked as an open format DJ for various clubs and bars. These days, I mostly DJ for fun while searching for those rare finds on Vinyl. Visit my {{Mixcloud}} to hear some of my latest mixes.'                , 'hobby'       , 3);

INSERT INTO site_postmeta (post_id, meta_key, meta_value) VALUES
(1, 'headline', 'Principal Software Engineer');

INSERT INTO links (link_title, url) VALUES
('GitHub'   ,'https://github.com/helloitsben'),
('LinkedIn' ,'https://www.linkedin.com/in/helloitsben/'),
('Flickr'   ,'https://www.flickr.com/photos/hello-its-ben'),
('Foto'     ,'https://the.fotoapp.co/ben.imagine'),
('Mixcloud' ,'https://www.mixcloud.com/helloitsben/'),
('Twitch'   ,'https://www.twitch.tv/helloitsben');