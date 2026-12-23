const {test}=require('node:test');
const assert=require('node:assert/strict');
const {execFileSync}=require('node:child_process');
const fs=require('node:fs');
const path=require('node:path');
const cwd=path.resolve(__dirname,'..');
const env={PATH:process.env.PATH,BAPX_TEST_MODE:'1',APP_URL:'https://drguhanramasamy.com'};
const php=code=>JSON.parse(execFileSync('php',['-r',code],{cwd,env,encoding:'utf8'}));

test('deployment credentials require the matching private file and OAEP envelope',()=>{
  const result=php(String.raw`
    require 'app/bootstrap.php';
    $key=openssl_pkey_new(['private_key_type'=>OPENSSL_KEYTYPE_RSA,'private_key_bits'=>3072]);
    $values=['dbname'=>'fixture','user'=>'local','pass'=>'fixture#','remote_pass'=>bin2hex(random_bytes(32))];
    openssl_public_encrypt(json_encode($values),$cipher,openssl_pkey_get_details($key)['key'],OPENSSL_PKCS1_OAEP_PADDING);
    $sealed=base64_encode($cipher);
    $file=tempnam(sys_get_temp_dir(),'db-key-test-');
    try {
        openssl_pkey_export_to_file($key,$file);
        chmod($file,0600);
        $open=App\Services\DeploymentDatabase::open(...);
        $wrong=$cipher; $wrong[0]=chr(ord($wrong[0])^1);
        echo json_encode([$open($sealed,$file)===$values,$open(base64_encode($wrong),$file),$open($sealed,$file.'.absent'),$open('invalid',$file)]);
    } finally {unlink($file);}
  `);
  assert.deepEqual(result,[true,null,null,null]);
});
test('Guhan content is independent and publication remains owner controlled',{skip:!fs.existsSync(path.join(cwd,'config/practice.php'))},()=>{
  const result=php(String.raw`
    require 'app/bootstrap.php';
    $p=App\Services\SiteProfileService::resolve([]);
    $fields=array_intersect_key($p,App\Services\SiteProfileService::FIELDS);
    $fields['name']='Edited profile';
    $record=['id'=>'app_settings','site_profile'=>['version'=>1,'published'=>$fields]];
    $blog=new App\Services\BlogService();
    $articles=$blog->all(false,['blog'=>true]);
    $draft=App\Services\SiteProfileService::transition([], 'save_draft', $fields);
    $identity=App\Services\SiteProfileService::publicIdentity(['id'=>'app_settings','site_profile'=>$draft]);
    echo json_encode([$p,App\Services\SiteProfileService::resolve($record)['name'],array_column($articles,'slug'),$blog->all(false,['blog'=>false]),$identity]);
  `);
  assert.equal(result[0].name,'Dr. Guhan Ramasamy');
  assert.equal(result[0].public_email,'drguhanramasamy@gmail.com');
  assert.match(result[0].address,/Coimbatore/);
  assert.ok(fs.existsSync(path.join(cwd,result[0].logo_url)));
  for(const key of ['facebook_url','instagram_url','youtube_url']) assert.match(result[0][key],/saagasurgicalcentre$/);
  assert.equal(result[1],'Edited profile');
  assert.ok(result[2].includes('hernia-repair') && result[2].includes('laparoscopic-surgery'));
  assert.doesNotMatch(JSON.stringify(result),/nebo|jankar/i);
  assert.deepEqual(result[3],[]);
  assert.equal(result[4].name,result[0].name);
  assert.deepEqual(result[4].phones,['+919080484865']);
});

test('the Guhan bridge fails closed without a distinct credential',()=>{
  const values=php(String.raw`
    require 'app/bootstrap.php';
    $_SERVER['BAPX_MYSQL_PASS']=str_repeat('a',64);
    $read=static fn()=>(require 'config/database.php')['remote_pass'];
    $missing=$read();
    $_SERVER['BAPX_REMOTE_DB_PASSWORD']=$_SERVER['BAPX_MYSQL_PASS'];
    $same=$read();
    $_SERVER['BAPX_REMOTE_DB_PASSWORD']=str_repeat('b',64);
    echo json_encode([$missing,$same,$read()===str_repeat('b',64)]);
  `);
  assert.deepEqual(values,['','',true]);
});

test('the hosted CLI resolves only the sealed bridge credential before a remote read',()=>{
  const parent=fs.mkdtempSync(path.join(require('node:os').tmpdir(),'guhan-cli-'));
  const root=path.join(parent,'public_html');
  try {
    for(const file of ['cli/bapXcms','app/bootstrap.php','app/Services/DeploymentDatabase.php','app/Services/EnvService.php','config/database.php']) {
      fs.mkdirSync(path.dirname(path.join(root,file)),{recursive:true});
      fs.copyFileSync(path.join(cwd,file),path.join(root,file));
    }
    execFileSync('php',['-r',String.raw`
      $key=openssl_pkey_new(['private_key_type'=>OPENSSL_KEYTYPE_RSA,'private_key_bits'=>3072]);
      $data=['dbname'=>'fixture','user'=>'local','pass'=>'fixture#','remote_pass'=>str_repeat('b',64)];
      openssl_public_encrypt(json_encode($data),$cipher,openssl_pkey_get_details($key)['key'],OPENSSL_PKCS1_OAEP_PADDING);
      openssl_pkey_export_to_file($key,'../.guhan-database.pem');
      chmod('../.guhan-database.pem',0600);
      file_put_contents('.env',"APP_URL=https://drguhanramasamy.com\nBAPX_SEALED_DATABASE=".base64_encode($cipher)."\n");
    `],{cwd:root,env:{PATH:process.env.PATH}});
    fs.writeFileSync(path.join(parent,'curl'),`#!/usr/bin/env bash
set -eu
[[ "$1" == -H && "$2" == @/dev/fd/* ]] || exit 1
read -r header < "\${2#@}"
[[ "$header" == "Authorization: Bearer ${'b'.repeat(64)}" ]] || exit 1
echo '{"data":[{"verified":true}]}'
`,{mode:0o700});
    const result=execFileSync('bash',['cli/bapXcms','db','raw','SELECT 1'],{cwd:root,env:{PATH:parent+':'+process.env.PATH},encoding:'utf8'});
    assert.deepEqual(JSON.parse(result),{verified:true});
  } finally {fs.rmSync(parent,{recursive:true,force:true});}
});

test('patient guide topics and related reading lead to published practice articles',
  {skip:!fs.existsSync(path.join(cwd,'config/practice.php'))},()=>{
  const [categories,articles]=php(String.raw`
    require 'app/bootstrap.php';
    $blog=new App\Services\BlogService();
    echo json_encode([$blog->categories(),$blog->all(false,['blog'=>true])],JSON_THROW_ON_ERROR);
  `);
  const topics=categories.map(c=>c.slug);
  assert.equal(new Set(topics).size,topics.length);
  assert.deepEqual(new Set(articles.map(a=>a.category)),new Set(topics));
  const guides=new Map(articles.map(a=>[a.slug,a]));
  for (const [slug,category] of Object.entries({
    'anal-fistula':'colorectal','piles-and-fissures':'colorectal','appendectomy':'laparoscopy',
    'gallbladder-removal':'laparoscopy','groin-hernia':'hernia','hiatus-hernia':'hernia',
    'difficulty-swallowing':'digestive-health','thyroid-nodules':'surgery','your-surgical-consultation':'help'
  })) assert.equal(guides.get(slug)?.category,category,slug);
  for (const article of articles) {
    assert.doesNotMatch(article.html,/jankar|kaizen gastro|nebowellness/i);
    for (const [,slug] of article.html.matchAll(/href="\/blog\/([\w-]+)"/g)) {
      assert.ok(guides.has(slug),article.slug+' links to missing guide '+slug);
    }
  }
  assert.match(guides.get('gallstones').html,/href="\/blog\/gallbladder-removal"/);
});

test('practice menus resolve published guides and respect hidden destinations',
  {skip:!fs.existsSync(path.join(cwd,'config/practice.php'))},()=>{
  const [config,menus,reduced,hidden,inventory,full]=php(String.raw`
    require 'app/bootstrap.php';
    $config=App\Services\SiteProfileService::practice();
    $profile=App\Services\SiteProfileService::resolve([]);
    $blog=new App\Services\BlogService();
    $items=[['key'=>'blog','url'=>'/blog'],['key'=>'about','url'=>'/about'],['key'=>'services','url'=>'/campaigns']];
    $articles=$blog->navigationArticles(['blog'=>true]);
    $menus=static fn($items,$posts)=>App\Services\SiteNavigationService::practiceMenus($items,$blog->categories(),$posts,$config,$profile);
    $subset=array_filter($articles,fn($row)=>$row['category']!=='cases' && $row['slug']!=='piles');
    echo json_encode([$config,$menus($items,$articles),$menus([$items[0]],$subset),
        $menus([],$articles),$articles,array_column($blog->all(false,['blog'=>true]),'slug')],JSON_THROW_ON_ERROR);
  `);
  assert.deepEqual(inventory.map(a=>a.slug),full);
  const home=execFileSync('php',['tests/fixtures/public-reading.php','/','guides'],{cwd,env,encoding:'utf8'});
  const grid=home.split('class="practice-reading__grid">')[1].split('</div>')[0];
  const slugs=Array.from(grid.matchAll(/href="\/blog\/([^"]+)"/g),match=>match[1]);
  assert.deepEqual(slugs,[...new Set([...config.home_guides.filter(key=>full.includes(key)),...full])]);
  assert.equal((grid.match(/<svg /g)??[]).length,full.length);
  assert.doesNotMatch(grid,/<img/);
  const topics=home.split('class="practice-reading__grid">')[2].split('</div>')[0];
  const categories=Array.from(topics.matchAll(/href="\/blog\/category\/([^"]+)"/g),match=>match[1]);
  assert.deepEqual(categories,['colorectal','laparoscopy','hernia','digestive-health','surgery','cases','help']);
  assert.deepEqual(Array.from(topics.matchAll(/<img src="([^"]+)"/g),match=>match[1]),
    categories.map(slug=>'/assets/images/practice/'+slug+'.webp'));
  assert.ok(inventory.every(a=>!('content' in a || 'html' in a)));
  for (const [category,items] of Object.entries(config.guide_menus)) {
    for (const [slug,label] of Object.entries(items)) {
      assert.ok(full.includes(slug),slug);
      assert.equal(menus[category].links['/blog/'+slug],label);
    }
  }
  for (const src of Object.values(config.consultation_images)) assert.ok(fs.existsSync(path.join(cwd,src)),src);
  for (const section of ['experience','training','research','saaga','consultation','videos']) {
    assert.ok(menus.about.links['/about#'+section]);
  }
  assert.equal(config.logo_url,'/assets/images/practice/saaga-dr-guhan.webp');
  assert.equal(config.surgeon.full_name,'Dr. Guhan Ramasamy Jeevanandam');
  assert.doesNotMatch(JSON.stringify(config.surgeon), /@|\+91|date of birth|referees/i);
  const [override,cleared]=php(String.raw`
    require 'app/bootstrap.php';
    $resolve=static fn($url)=>App\Services\SiteProfileService::resolve(['logo_url'=>$url])['logo_url'];
    echo json_encode([$resolve('/assets/images/practice/saaga-surgical-centre.png'), $resolve('')]);
  `);
  assert.equal(override,'/assets/images/practice/saaga-surgical-centre.png');
  assert.equal(cleared,'');
  assert.equal(menus.help.links['/campaigns'],'Consultation options');
  assert.equal(reduced.cases,undefined);
  assert.equal(reduced.about,undefined);
  assert.equal(reduced.colorectal.links['/blog/piles'],undefined);
  assert.equal(reduced.help.links['/campaigns'],undefined);
  assert.deepEqual(hidden,[]);
});

test('practice mail separates clinic details, patient receipts and one-time codes',
  {skip:!fs.existsSync(path.join(cwd,'config/practice.php'))},()=>{
  const [patient,admin,otp,delivery,text,reset,disabled,custom,resetHtml,dark]=php(String.raw`
    require 'app/bootstrap.php';
    use App\Services\{PracticeMail,SettingsService,MailQueueService,SmtpMailer};
    $settings=new ReflectionProperty(SettingsService::class,'cache');
    $settings->setValue(null,['id'=>'app_settings']);
    $submission=['id'=>'campaign_1234567890','name'=>'Sam <Test>','subject'=>'Request','email'=>'test@example.test',
      'message'=>'Private question <script>alert(1)</script>', 'form_data'=>['when'=>'Friday & Saturday'],
      'form_labels'=>['when'=>'Availability <days>']];
    $queue=new MailQueueService();
    $wrap=new ReflectionMethod($queue,'wrapHtml');
    $patient=$wrap->invoke($queue,PracticeMail::receipt($submission),'customer','contact_customer_confirmation');
    $admin=$wrap->invoke($queue,PracticeMail::alert($submission),'admin','contact_admin');
    $otp=PracticeMail::verification('123456',10);
    $test=PracticeMail::deliveryTest('smtp','sender@example.test','Test time');
    $mailer=new SmtpMailer(['mail_from_email'=>'sender@example.test','mail_from_name'=>'Test clinic']);
    $plain=static function($html) use ($mailer) {
      $mime=$mailer->buildMessage('user@example.test','Test',$html);
      preg_match('/Content-Type: text\/plain;.*?base64\r\n\r\n(.*?)\r\n--/s',$mime,$matches);
      return base64_decode($matches[1],true);
    };
    $reset=$wrap->invoke($queue,MailQueueService::button('Reset password','https://example.test/reset?token=fixture&a=1'),'customer','password_reset');
    $settings->setValue(null,['id'=>'app_settings','logo_url'=>'','clinic_phones'=>[]]);
    $disabled=PracticeMail::verification('234567',10);
    $settings->setValue(null,['id'=>'app_settings','palette_primary'=>'#114466','palette_link'=>'#125544']);
    $custom=PracticeMail::deliveryTest('smtp','sender@example.test','Test time');
    $settings->setValue(null,['id'=>'app_settings','palette_canvas'=>'#000000','palette_text'=>'#FFFFFF','palette_link'=>'#EEFFEE']);
    echo json_encode([$patient,$admin,$otp,$test,$plain($patient),$plain($reset),$disabled,$custom,$reset,PracticeMail::verification('234567',10)]);
  `);
  assert.match(dark,/bgcolor="#000000"/i);
  assert.doesNotMatch(dark,/(?:;|")color:#(?:ffffff|eeffee)/i);
  assert.match(dark,/color:#103b37;overflow-wrap[^>]*>\s*<p[^>]*>Enter this code/i);
  assert.match(custom,/#114466/i);
  assert.match(custom,/#125544/i);
  for(const html of [patient,admin,otp,delivery,resetHtml]) {
    assert.match(html,/bgcolor="#FAF8F1"/i);
    assert.match(html,/color:#103B37/i);
    assert.match(html,/#006766/i);
    const logo=html.match(/<img\b[^>]*>/i)?.[0] ?? '';
    assert.match(logo,/height:auto/);
    assert.match(logo,/border-radius:0/);
    assert.doesNotMatch(logo,/\sheight=|border-radius:50%/i);
    assert.doesNotMatch(html,/#(?:2c5aa0|4472c4|70ad47|2f3437)/i);
    assert.equal(html.match(/<!doctype html>/gi).length,1);
    assert.match(html,/saaga-dr-guhan\.webp/);
    assert.doesNotMatch(html,/<script|<form|<iframe|href="\//i);
  }
  assert.match(patient,/Sam &lt;Test&gt;/);
  assert.match(patient,/wait for the clinic to confirm/);
  assert.doesNotMatch(patient,/Private question|Friday|\/admin|test@example/);
  assert.match(admin,/Availability &lt;days&gt;/);
  assert.match(admin,/mailto:test@example.test/);
  assert.match(admin,/Friday &amp; Saturday/);
  assert.match(admin,/Private question &lt;script&gt;/);
  assert.match(admin,/\/admin\/contact-submissions/);
  assert.match(otp,/123456[\s\S]*10 minutes/);
  assert.match(delivery,/No appointment was requested or scheduled/);
  assert.match(text,/Sam <Test>/);
  assert.match(text,/https:\/\/drguhanramasamy\.com\/contact/);
  assert.doesNotMatch(text,/media only|!important|&lt;|<wbr>/);
  assert.match(reset,/https:\/\/example\.test\/reset\?token=fixture&a=1/);
  assert.doesNotMatch(disabled,/<img|tel:/);
});

test('featured guide respects explicit and editor-saved covers before topic artwork',
  {skip:!fs.existsSync(path.join(cwd,'config/practice.php'))},()=>{
  const covers=php(String.raw`
    require 'app/bootstrap.php';
    $__practice=true;
    $activeCategory=null;
    $categories=[['slug'=>'hernia','name'=>'Hernia']];
    $topicArt=['hernia'=>'/topic.webp'];
    $result=[];
    foreach ([['image'=>'/custom.webp','og_image'=>'/editor.webp'],['image'=>'','og_image'=>'/editor.webp'],[]] as $cover) {
      $posts=[$cover+['slug'=>'example','title'=>'Example','category'=>'hernia','summary'=>'Example']];
      ob_start();
      require 'views/public/blog.php';
      preg_match('/class="guide-illustration" src="([^"]+)"/',ob_get_clean(),$match);
      $result[]=$match[1]??null;
    }
    echo json_encode($result);
  `);
  assert.deepEqual(covers,['/custom.webp','/editor.webp','/topic.webp']);
});

test('receipt field text uses the contrast of the actual published canvas',
  {skip:!fs.existsSync(path.join(cwd,'config/practice.php'))},()=>{
  const receipt=php(String.raw`
    require 'app/bootstrap.php';
    (new ReflectionProperty(App\Services\SettingsService::class,'cache'))->setValue(null,
      ['id'=>'app_settings','palette_canvas'=>'#888888','palette_link'=>'#121212']);
    echo json_encode(App\Services\PracticeMail::receipt(['id'=>'example']));
  `);
  assert.match(receipt,/background:#888888/);
  assert.match(receipt,/color:#000000"><span[^>]+>example/);
  assert.match(receipt,/color:#121212;/);
});

test('practice requests require a prior, scoped and unconsumed email verification even during outages',
  {skip:!fs.existsSync(path.join(cwd,'config/practice.php'))},()=>{
  const result=php(String.raw`
    require 'app/bootstrap.php';
    use App\Services\{EmailOtpService,CampaignPageService};
    $otp=new EmailOtpService();
    $email='visitor@example.test';
    $service=new CampaignPageService();
    $pages=(new ReflectionMethod($service,'publicPages'))->invoke($service,[
        ['slug'=>'example','title'=>'Example','status'=>'published','form_require_otp'=>false],
        ['slug'=>'private','title'=>'Private','status'=>'draft']
    ]);
    $test=[count($pages)===1 && $pages[0]['form_require_otp']];
    $_SESSION['email_otp_failed_at']=time();
    foreach (['contact','campaign:example'] as $context) {
        $key=(new ReflectionMethod($otp,'key'))->invoke($otp,$context,$email);
        $test[]=!$otp->available() && !$otp->allowsSubmission($context,$email,'');
        $_SESSION['email_otps'][$key]=['hash'=>password_hash('654321',PASSWORD_DEFAULT),'expires_at'=>time()+600];
        $test[]=!$otp->allowsSubmission($context,$email,'654321');
        $test[]=!$otp->verify($context,$email,'123456');
        $test[]=$otp->verify($context,$email,'654321');
        $test[]=!$otp->allowsSubmission($context,'different@example.test','');
        $test[]=!$otp->allowsSubmission('campaign:other',$email,'');
        $test[]=$otp->allowsSubmission($context,strtoupper($email),'');
        $_SESSION['email_otps'][$key]['expires_at']=time()-1;
        $test[]=!$otp->allowsSubmission($context,$email,'');
        $_SESSION['email_otps'][$key]['expires_at']=time()+600;
        $otp->consume($context,$email);
        $test[]=!$otp->allowsSubmission($context,$email,'');
    }
    echo json_encode($test);
  `);
  assert.deepEqual(result,Array(19).fill(true));
});
