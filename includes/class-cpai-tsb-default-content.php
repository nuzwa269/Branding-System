<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bilingual starter content for YouTube, Instagram and TikTok, plus a safe
 * one-time upgrade that fills only platforms that still have no questions.
 *
 * @since      1.0.2
 * @package    CoachPro_AI_Social_Branding
 * @subpackage CoachPro_AI_Social_Branding/includes
 */
class CPAI_TSB_Default_Content {

	/**
	 * Bump when new starter content should be offered to existing installs.
	 */
	const CONTENT_VERSION = 2;

	/**
	 * Option that stores which content version has been applied.
	 */
	const VERSION_OPTION = 'cpai_tsb_content_version';

	/**
	 * Urdu platform names.
	 *
	 * @return array
	 */
	public static function platform_names_ur() {
		return array(
			'facebook'  => 'فیس بک',
			'youtube'   => 'یوٹیوب',
			'instagram' => 'انسٹاگرام',
			'tiktok'    => 'ٹک ٹاک',
		);
	}

	/**
	 * Urdu name for a platform slug.
	 *
	 * @param string $slug Platform slug.
	 * @return string
	 */
	public static function platform_name_ur( $slug ) {
		$names = self::platform_names_ur();
		return isset( $names[ $slug ] ) ? $names[ $slug ] : '';
	}

	/**
	 * Whether starter questions exist for this slug in this class.
	 *
	 * @param string $slug Platform slug.
	 * @return bool
	 */
	public static function has_questions( $slug ) {
		return in_array( $slug, array( 'youtube', 'instagram', 'tiktok' ), true );
	}

	/**
	 * Starter questions for a platform.
	 *
	 * @param string $slug Platform slug.
	 * @return array Empty array when this class has no content for the slug.
	 */
	public static function questions( $slug ) {
		switch ( $slug ) {
			case 'youtube':
				$rows = self::youtube_rows();
				break;
			case 'instagram':
				$rows = self::instagram_rows();
				break;
			case 'tiktok':
				$rows = self::tiktok_rows();
				break;
			default:
				return array();
		}

		$questions = array();
		foreach ( array_values( $rows ) as $index => $row ) {
			$questions[] = self::build_question( $index + 1, $row );
		}

		return $questions;
	}

	/**
	 * Runs once per content version. Fills Urdu platform names and starter
	 * questions only where the admin has not entered anything yet.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		if ( absint( get_option( self::VERSION_OPTION, 0 ) ) >= self::CONTENT_VERSION ) {
			return;
		}

		$platforms = get_option( 'cpai_tsb_platforms' );

		// Legacy list-shaped data is migrated by the admin screen; leave it alone.
		if ( is_array( $platforms ) && ! isset( $platforms[0] ) ) {
			$changed = false;

			foreach ( $platforms as $slug => $platform ) {
				if ( ! is_array( $platform ) ) {
					continue;
				}

				if ( empty( $platform['name_ur'] ) && '' !== self::platform_name_ur( $slug ) ) {
					$platforms[ $slug ]['name_ur'] = self::platform_name_ur( $slug );
					$changed                       = true;
				}

				if ( self::has_questions( $slug ) && ! self::platform_has_content( $platform ) ) {
					$platforms[ $slug ]['questions'] = self::questions( $slug );
					$changed                         = true;
				}
			}

			if ( $changed ) {
				update_option( 'cpai_tsb_platforms', $platforms );
			}
		}

		update_option( self::VERSION_OPTION, self::CONTENT_VERSION );
	}

	/**
	 * Whether a stored platform has at least one question with text.
	 *
	 * @param array $platform Stored platform.
	 * @return bool
	 */
	private static function platform_has_content( $platform ) {
		if ( empty( $platform['questions'] ) || ! is_array( $platform['questions'] ) ) {
			return false;
		}

		foreach ( $platform['questions'] as $question ) {
			if ( ! is_array( $question ) ) {
				continue;
			}
			$text_en = isset( $question['text_en'] ) ? trim( (string) $question['text_en'] ) : '';
			$text_ur = isset( $question['text_ur'] ) ? trim( (string) $question['text_ur'] ) : '';
			if ( '' !== $text_en || '' !== $text_ur ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Expand a compact row into the stored question shape.
	 *
	 * @param int   $index Position.
	 * @param array $row   Compact row.
	 * @return array
	 */
	private static function build_question( $index, $row ) {
		return array(
			'id'                      => 'q' . absint( $index ),
			'text_en'                 => $row['q_en'],
			'text_ur'                 => $row['q_ur'],
			'compare_left_image_url'  => '',
			'compare_right_image_url' => '',
			'instruction_en'          => array(
				'title'           => $row['title_en'],
				'steps'           => $row['steps_en'],
				'tips'            => array( $row['tip_en'] ),
				'tool'            => $row['tool_en'],
				'tool_link'       => $row['tool_en'],
				'prompt_template' => isset( $row['prompt_en'] ) ? $row['prompt_en'] : '',
			),
			'instruction_ur'          => array(
				'title'           => $row['title_ur'],
				'steps'           => $row['steps_ur'],
				'tips'            => array( $row['tip_ur'] ),
				'tool'            => $row['tool_ur'],
				'tool_link'       => $row['tool_ur'],
				'prompt_template' => isset( $row['prompt_ur'] ) ? $row['prompt_ur'] : '',
			),
		);
	}

	/**
	 * YouTube starter content.
	 *
	 * @return array
	 */
	private static function youtube_rows() {
		return array(
			array(
				'q_en'     => 'Do your YouTube channel name and @handle clearly show who you are and what subject you teach?',
				'q_ur'     => 'کیا آپ کے یوٹیوب چینل کا نام اور @ہینڈل واضح بتاتا ہے کہ آپ کون ہیں اور کون سا مضمون پڑھاتے ہیں؟',
				'title_en' => 'Make your channel name searchable',
				'title_ur' => 'چینل کا نام تلاش کے قابل بنائیں',
				'steps_en' => array(
					'Use your name plus your subject, for example "Sana Khan | Maths Made Easy".',
					'Pick a short @handle that is easy to say and spell, and use the same handle on every platform.',
					'Avoid random numbers or school names that may change later.',
				),
				'steps_ur' => array(
					'اپنے نام کے ساتھ مضمون لکھیں، مثلاً "ثنا خان | آسان ریاضی"۔',
					'ایسا مختصر @ہینڈل چنیں جو بولنے اور لکھنے میں آسان ہو، اور ہر پلیٹ فارم پر یہی ہینڈل رکھیں۔',
					'بے ترتیب نمبر یا ایسے اسکول کا نام نہ لکھیں جو آگے چل کر بدل سکتا ہو۔',
				),
				'tip_en'   => 'Students search by subject and class, so a name with your subject helps them find you.',
				'tip_ur'   => 'طلبہ مضمون اور کلاس سے تلاش کرتے ہیں، اس لیے نام میں مضمون ہونے سے وہ آپ تک جلدی پہنچتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> YouTube Studio, Customization, Basic info.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> یوٹیوب اسٹوڈیو، کسٹمائزیشن، بیسک انفو۔',
			),
			array(
				'q_en'     => 'Does your channel banner say what you teach, for which class, and when new videos come out?',
				'q_ur'     => 'کیا چینل بینر پر لکھا ہے کہ آپ کیا پڑھاتے ہیں، کس کلاس کے لیے، اور نئی ویڈیو کب آتی ہے؟',
				'title_en' => 'Turn your banner into a promise',
				'title_ur' => 'بینر کو ایک واضح وعدہ بنائیں',
				'steps_en' => array(
					'Write one line on the banner: subject, class level and the result students get.',
					'Add your upload days, for example "New lesson every Monday and Thursday".',
					'Keep all text inside the centre safe area so it shows on phones, and use a clear profile photo of your face.',
				),
				'steps_ur' => array(
					'بینر پر ایک جملہ لکھیں: مضمون، کلاس لیول اور طلبہ کو ملنے والا نتیجہ۔',
					'اپ لوڈ کے دن لکھیں، مثلاً "ہر پیر اور جمعرات کو نیا سبق"۔',
					'تمام ٹیکسٹ درمیان کے محفوظ حصے میں رکھیں تاکہ موبائل پر نظر آئے، اور پروفائل پر اپنے چہرے کی واضح تصویر لگائیں۔',
				),
				'tip_en'   => 'A fixed upload schedule on the banner tells students when to come back.',
				'tip_ur'   => 'بینر پر مقررہ شیڈول طلبہ کو بتاتا ہے کہ انہیں کب واپس آنا ہے۔',
				'tool_en'  => '<em>Tool idea:</em> Canva YouTube banner template (2560 x 1440).',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> Canva یوٹیوب بینر ٹیمپلیٹ (2560 x 1440)۔',
			),
			array(
				'q_en'     => 'Does your channel description explain who you help, what they will learn and how to contact you?',
				'q_ur'     => 'کیا چینل کی تفصیل میں لکھا ہے کہ آپ کس کی مدد کرتے ہیں، وہ کیا سیکھیں گے اور آپ سے رابطہ کیسے کریں؟',
				'title_en' => 'Write a student-focused channel description',
				'title_ur' => 'طلبہ پر مرکوز چینل تفصیل لکھیں',
				'steps_en' => array(
					'Start with the students you teach and the problem you solve for them.',
					'List your main topics or classes using the words students type in search.',
					'End with your contact or class booking link and your upload schedule.',
				),
				'steps_ur' => array(
					'شروع میں بتائیں کہ آپ کن طلبہ کو پڑھاتے ہیں اور ان کا کون سا مسئلہ حل کرتے ہیں۔',
					'اپنے اہم موضوعات یا کلاسیں ان الفاظ میں لکھیں جو طلبہ سرچ میں لکھتے ہیں۔',
					'آخر میں رابطے یا کلاس بکنگ کا لنک اور اپ لوڈ شیڈول دیں۔',
				),
				'tip_en'   => 'The first two lines matter most, because that is what people see before they click more.',
				'tip_ur'   => 'پہلی دو لائنیں سب سے اہم ہیں، کیونکہ "مزید" دبانے سے پہلے لوگ وہی دیکھتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> 3-part description formula: who, what, how to join.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> تین حصوں والا فارمولا: کس کے لیے، کیا سیکھیں گے، کیسے جڑیں۔',
				'prompt_en' => 'Write a YouTube channel description for a [subject] teacher who teaches [class level]. Mention the main topics, the result students get, the upload days [days], and end with how to contact me. Keep it under 150 words.',
				'prompt_ur' => 'ایک [مضمون] کے استاد کے لیے یوٹیوب چینل کی تفصیل لکھیں جو [کلاس لیول] کو پڑھاتے ہیں۔ اہم موضوعات، طلبہ کو ملنے والا نتیجہ اور اپ لوڈ کے دن [دن] لکھیں، اور آخر میں رابطے کا طریقہ بتائیں۔ 150 الفاظ سے کم رکھیں۔',
			),
			array(
				'q_en'     => 'Do new visitors see a short featured video that introduces you and your teaching style?',
				'q_ur'     => 'کیا نئے آنے والوں کو ایک مختصر نمایاں ویڈیو نظر آتی ہے جو آپ کا اور آپ کے پڑھانے کے انداز کا تعارف کرائے؟',
				'title_en' => 'Add a welcome video for new visitors',
				'title_ur' => 'نئے ناظرین کے لیے خوش آمدید ویڈیو لگائیں',
				'steps_en' => array(
					'Record a 60 to 90 second video: who you are, who you teach and what they will gain.',
					'Show a 10 second sample of how you explain a topic.',
					'Set it as the featured video for people who have not subscribed yet.',
				),
				'steps_ur' => array(
					'ساٹھ سے نوے سیکنڈ کی ویڈیو بنائیں: آپ کون ہیں، کسے پڑھاتے ہیں اور انہیں کیا فائدہ ہوگا۔',
					'دس سیکنڈ کی جھلک دکھائیں کہ آپ کوئی موضوع کیسے سمجھاتے ہیں۔',
					'اسے ان لوگوں کے لیے نمایاں ویڈیو بنائیں جنہوں نے ابھی سبسکرائب نہیں کیا۔',
				),
				'tip_en'   => 'Parents often decide in the first minute, so let them see your face and hear your voice early.',
				'tip_ur'   => 'والدین اکثر پہلے منٹ میں فیصلہ کرتے ہیں، اس لیے شروع ہی میں اپنا چہرہ اور آواز سامنے لائیں۔',
				'tool_en'  => '<em>Tool idea:</em> YouTube Studio, Customization, Layout, video spotlight.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> یوٹیوب اسٹوڈیو، کسٹمائزیشن، لے آؤٹ، ویڈیو اسپاٹ لائٹ۔',
			),
			array(
				'q_en'     => 'Are your thumbnails easy to read on a phone and consistent in colour and style?',
				'q_ur'     => 'کیا آپ کے تھمب نیل موبائل پر آسانی سے پڑھے جاتے ہیں اور رنگ و انداز میں یکساں ہیں؟',
				'title_en' => 'Design clear, branded thumbnails',
				'title_ur' => 'واضح اور برانڈڈ تھمب نیل بنائیں',
				'steps_en' => array(
					'Use 3 to 4 large words that name the topic, not the full title.',
					'Show your face or one clear visual, with strong contrast against the background.',
					'Keep the same fonts, colours and layout so students recognise your videos.',
				),
				'steps_ur' => array(
					'تین چار بڑے الفاظ میں موضوع لکھیں، پورا عنوان نہیں۔',
					'اپنا چہرہ یا ایک واضح تصویر رکھیں، اور پس منظر سے نمایاں کنٹراسٹ ہو۔',
					'ایک ہی فونٹ، رنگ اور ترتیب رکھیں تاکہ طلبہ آپ کی ویڈیو فوراً پہچان لیں۔',
				),
				'tip_en'   => 'Check every thumbnail at small size before uploading; most students watch on mobile.',
				'tip_ur'   => 'اپ لوڈ سے پہلے ہر تھمب نیل چھوٹے سائز میں دیکھیں، زیادہ تر طلبہ موبائل پر دیکھتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> Canva thumbnail template (1280 x 720).',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> Canva تھمب نیل ٹیمپلیٹ (1280 x 720)۔',
			),
			array(
				'q_en'     => 'Do your video titles use the exact words students search for, such as the class and topic?',
				'q_ur'     => 'کیا آپ کی ویڈیو کے عنوان میں وہی الفاظ ہیں جو طلبہ سرچ کرتے ہیں، جیسے کلاس اور موضوع؟',
				'title_en' => 'Write search-friendly titles',
				'title_ur' => 'سرچ کے مطابق عنوان لکھیں',
				'steps_en' => array(
					'Put the topic first, then the class or exam, for example "Quadratic Equations | Class 10 Maths".',
					'Type your topic into YouTube search and note the suggestions that appear.',
					'Keep titles honest and under about 60 characters so they are not cut off.',
				),
				'steps_ur' => array(
					'پہلے موضوع اور پھر کلاس یا امتحان لکھیں، مثلاً "دو درجی مساوات | دسویں جماعت ریاضی"۔',
					'یوٹیوب سرچ میں اپنا موضوع لکھیں اور جو تجاویز آئیں انہیں نوٹ کریں۔',
					'عنوان سچا رکھیں اور تقریباً 60 حروف سے کم، تاکہ کٹ نہ جائے۔',
				),
				'tip_en'   => 'If your students search in Urdu or Roman Urdu, add that wording too.',
				'tip_ur'   => 'اگر آپ کے طلبہ اردو یا رومن اردو میں سرچ کرتے ہیں تو وہ الفاظ بھی شامل کریں۔',
				'tool_en'  => '<em>Tool idea:</em> YouTube search suggestions and the Research tab in YouTube Studio.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> یوٹیوب سرچ کی تجاویز اور یوٹیوب اسٹوڈیو کا ریسرچ ٹیب۔',
				'prompt_en' => 'Suggest 5 YouTube titles for my lesson on [topic] for [class or exam]. Put the topic first, use words students search for, and keep each under 60 characters.',
				'prompt_ur' => 'میرے [موضوع] کے سبق کے لیے، جو [کلاس یا امتحان] کے لیے ہے، یوٹیوب کے 5 عنوان تجویز کریں۔ موضوع پہلے رکھیں، طلبہ کے سرچ والے الفاظ استعمال کریں، اور ہر عنوان 60 حروف سے کم ہو۔',
			),
			array(
				'q_en'     => 'Are your lessons grouped into playlists by class, chapter or exam?',
				'q_ur'     => 'کیا آپ کے اسباق کلاس، باب یا امتحان کے حساب سے پلے لسٹس میں ترتیب دیے گئے ہیں؟',
				'title_en' => 'Organise lessons into playlists',
				'title_ur' => 'اسباق کو پلے لسٹس میں ترتیب دیں',
				'steps_en' => array(
					'Create one playlist per class or chapter, for example "Class 9 Physics, Chapter 1 to 9".',
					'Arrange videos in teaching order so students can study step by step.',
					'Show your main playlists as sections on your channel home page.',
				),
				'steps_ur' => array(
					'ہر کلاس یا باب کی الگ پلے لسٹ بنائیں، مثلاً "نویں جماعت فزکس، باب 1 تا 9"۔',
					'ویڈیوز کو پڑھانے کی ترتیب سے رکھیں تاکہ طلبہ قدم بہ قدم پڑھ سکیں۔',
					'اہم پلے لسٹس کو چینل کے ہوم پیج پر سیکشن کے طور پر دکھائیں۔',
				),
				'tip_en'   => 'Playlists keep students watching your next lesson instead of someone else.',
				'tip_ur'   => 'پلے لسٹ کی وجہ سے طلبہ کسی اور کے بجائے آپ کا اگلا سبق دیکھتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> YouTube Studio, Content, Playlists.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> یوٹیوب اسٹوڈیو، کنٹینٹ، پلے لسٹس۔',
			),
			array(
				'q_en'     => 'Do you post YouTube Shorts that lead viewers to your full lessons?',
				'q_ur'     => 'کیا آپ یوٹیوب شارٹس بناتے ہیں جو ناظرین کو آپ کے مکمل اسباق تک لے جائیں؟',
				'title_en' => 'Use Shorts to bring in new students',
				'title_ur' => 'نئے طلبہ لانے کے لیے شارٹس استعمال کریں',
				'steps_en' => array(
					'Cut one quick trick, formula or common mistake from each full lesson.',
					'Start with the question in the first two seconds and keep it vertical.',
					'Link the Short to the full lesson with the related video option.',
				),
				'steps_ur' => array(
					'ہر مکمل سبق میں سے ایک فوری ٹرک، فارمولا یا عام غلطی الگ کریں۔',
					'پہلے دو سیکنڈ میں سوال سامنے رکھیں اور ویڈیو عمودی بنائیں۔',
					'"متعلقہ ویڈیو" کے آپشن سے شارٹ کو مکمل سبق سے جوڑیں۔',
				),
				'tip_en'   => 'Shorts reach new people; full lessons build trust. Use both together.',
				'tip_ur'   => 'شارٹس نئے لوگوں تک پہنچتے ہیں اور مکمل اسباق اعتماد بناتے ہیں، دونوں ساتھ استعمال کریں۔',
				'tool_en'  => '<em>Tool idea:</em> YouTube app Shorts editor or CapCut.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> یوٹیوب ایپ کا شارٹس ایڈیٹر یا CapCut۔',
			),
			array(
				'q_en'     => 'Does every video have chapters, captions and an end screen that points to the next lesson?',
				'q_ur'     => 'کیا ہر ویڈیو میں چیپٹرز، کیپشنز اور اینڈ اسکرین ہے جو اگلے سبق کی طرف لے جائے؟',
				'title_en' => 'Make each video easy to study from',
				'title_ur' => 'ہر ویڈیو کو پڑھائی کے لیے آسان بنائیں',
				'steps_en' => array(
					'Add timestamps in the description starting at 00:00 so YouTube shows chapters.',
					'Check and correct captions so students can follow in a noisy place.',
					'Add an end screen with the next lesson and a subscribe button.',
				),
				'steps_ur' => array(
					'تفصیل میں 00:00 سے شروع ہونے والے ٹائم اسٹیمپس لکھیں تاکہ یوٹیوب چیپٹرز دکھائے۔',
					'کیپشنز چیک کر کے درست کریں تاکہ طلبہ شور والی جگہ پر بھی سمجھ سکیں۔',
					'اینڈ اسکرین پر اگلا سبق اور سبسکرائب بٹن لگائیں۔',
				),
				'tip_en'   => 'Chapters let students jump straight to the part they need before an exam.',
				'tip_ur'   => 'چیپٹرز کی مدد سے طلبہ امتحان سے پہلے سیدھا مطلوبہ حصے پر جا سکتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> YouTube Studio, Subtitles and End screen editor.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> یوٹیوب اسٹوڈیو، سب ٹائٹلز اور اینڈ اسکرین ایڈیٹر۔',
			),
			array(
				'q_en'     => 'Do you check YouTube Studio analytics every month and reply to comments regularly?',
				'q_ur'     => 'کیا آپ ہر مہینے یوٹیوب اسٹوڈیو کی اینالیٹکس دیکھتے ہیں اور باقاعدگی سے کمنٹس کا جواب دیتے ہیں؟',
				'title_en' => 'Improve with data and conversation',
				'title_ur' => 'ڈیٹا اور گفتگو سے بہتری لائیں',
				'steps_en' => array(
					'Note your top 5 videos by watch time and make more on those topics.',
					'Check audience retention to see where students stop watching, and shorten that part next time.',
					'Reply to questions in comments and turn common questions into new videos.',
				),
				'steps_ur' => array(
					'واچ ٹائم کے لحاظ سے اپنی ٹاپ 5 ویڈیوز نوٹ کریں اور انہی موضوعات پر مزید بنائیں۔',
					'آڈینس ریٹینشن دیکھیں کہ طلبہ کہاں ویڈیو چھوڑتے ہیں، اور اگلی بار وہ حصہ مختصر کریں۔',
					'کمنٹس میں سوالوں کا جواب دیں اور بار بار آنے والے سوالوں پر نئی ویڈیو بنائیں۔',
				),
				'tip_en'   => 'Your comment section is a free list of what students want to learn next.',
				'tip_ur'   => 'کمنٹ سیکشن مفت فہرست ہے کہ طلبہ آگے کیا سیکھنا چاہتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> YouTube Studio Analytics, monthly review sheet.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> یوٹیوب اسٹوڈیو اینالیٹکس، ماہانہ ریویو شیٹ۔',
			),
		);
	}

	/**
	 * Instagram starter content.
	 *
	 * @return array
	 */
	private static function instagram_rows() {
		return array(
			array(
				'q_en'     => 'Is your Instagram set up as a professional (creator) account with the right category?',
				'q_ur'     => 'کیا آپ کا انسٹاگرام پروفیشنل (کری ایٹر) اکاؤنٹ ہے اور درست کیٹیگری منتخب ہے؟',
				'title_en' => 'Switch to a professional account',
				'title_ur' => 'پروفیشنل اکاؤنٹ پر منتقل ہوں',
				'steps_en' => array(
					'Go to Settings and switch to a professional account, choosing Creator.',
					'Pick a category such as Teacher, Tutor or Education and show it on your profile.',
					'Add contact options so parents and students can reach you easily.',
				),
				'steps_ur' => array(
					'سیٹنگز میں جا کر پروفیشنل اکاؤنٹ پر منتقل ہوں اور کری ایٹر منتخب کریں۔',
					'ٹیچر، ٹیوٹر یا ایجوکیشن جیسی کیٹیگری چنیں اور اسے پروفائل پر دکھائیں۔',
					'رابطے کے آپشن شامل کریں تاکہ والدین اور طلبہ آسانی سے رابطہ کر سکیں۔',
				),
				'tip_en'   => 'A professional account gives you Insights, which show what your audience likes.',
				'tip_ur'   => 'پروفیشنل اکاؤنٹ سے Insights ملتی ہیں جو بتاتی ہیں کہ آپ کے فالوورز کو کیا پسند ہے۔',
				'tool_en'  => '<em>Tool idea:</em> Instagram Settings, Account type and tools.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> انسٹاگرام سیٹنگز، اکاؤنٹ ٹائپ اینڈ ٹولز۔',
			),
			array(
				'q_en'     => 'Does your profile photo show your face clearly, and does your name field include your subject?',
				'q_ur'     => 'کیا پروفائل تصویر میں آپ کا چہرہ واضح ہے، اور نام والے خانے میں آپ کا مضمون لکھا ہے؟',
				'title_en' => 'Fix your photo and name field',
				'title_ur' => 'تصویر اور نام کا خانہ درست کریں',
				'steps_en' => array(
					'Use a close, well-lit photo of your face; it shows as a small circle.',
					'Write your name and subject in the name field, for example "Ayesha | English Teacher".',
					'Keep the same photo on all your platforms so people recognise you.',
				),
				'steps_ur' => array(
					'چہرے کی قریب سے لی گئی، اچھی روشنی والی تصویر لگائیں، یہ چھوٹے دائرے میں نظر آتی ہے۔',
					'نام والے خانے میں نام اور مضمون لکھیں، مثلاً "عائشہ | انگلش ٹیچر"۔',
					'تمام پلیٹ فارمز پر ایک ہی تصویر رکھیں تاکہ لوگ آپ کو پہچانیں۔',
				),
				'tip_en'   => 'The name field is searchable, so the subject word helps new students find you.',
				'tip_ur'   => 'نام والا خانہ سرچ میں آتا ہے، اس لیے مضمون کا لفظ نئے طلبہ کو آپ تک پہنچاتا ہے۔',
				'tool_en'  => '<em>Tool idea:</em> Canva circle profile photo frame.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> Canva گول پروفائل فوٹو فریم۔',
			),
			array(
				'q_en'     => 'Does your bio say who you teach, what result they get, and what to do next, with a working link?',
				'q_ur'     => 'کیا بایو میں لکھا ہے کہ آپ کسے پڑھاتے ہیں، انہیں کیا نتیجہ ملتا ہے، اگلا قدم کیا ہے، اور لنک کام کرتا ہے؟',
				'title_en' => 'Write a 150-character bio that converts',
				'title_ur' => '150 حروف کا مؤثر بایو لکھیں',
				'steps_en' => array(
					'Line 1: who you teach and the subject.',
					'Line 2: one result or proof, such as years of experience or student results.',
					'Line 3: a clear call to action pointing to your link for classes, notes or WhatsApp.',
				),
				'steps_ur' => array(
					'پہلی لائن: آپ کسے اور کون سا مضمون پڑھاتے ہیں۔',
					'دوسری لائن: ایک نتیجہ یا ثبوت، جیسے تجربے کے سال یا طلبہ کے نتائج۔',
					'تیسری لائن: واضح اگلا قدم جو کلاسز، نوٹس یا واٹس ایپ کے لنک کی طرف لے جائے۔',
				),
				'tip_en'   => 'Instagram allows up to 5 links; put the most important one first.',
				'tip_ur'   => 'انسٹاگرام پر 5 تک لنک لگ سکتے ہیں، سب سے اہم لنک پہلے رکھیں۔',
				'tool_en'  => '<em>Tool idea:</em> 3-line bio formula worksheet.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> تین لائن بایو فارمولا شیٹ۔',
				'prompt_en' => 'Write 3 Instagram bios under 150 characters for a [subject] teacher for [class level]. Each should say who I teach, one result or proof, and end with a call to action to [classes, notes or WhatsApp].',
				'prompt_ur' => 'ایک [مضمون] کے استاد کے لیے، جو [کلاس لیول] کو پڑھاتے ہیں، 150 حروف سے کم کے 3 انسٹاگرام بایو لکھیں۔ ہر ایک میں بتائیں کہ میں کسے پڑھاتا/پڑھاتی ہوں، ایک نتیجہ یا ثبوت دیں، اور آخر میں [کلاسز، نوٹس یا واٹس ایپ] کی طرف واضح دعوت دیں۔',
			),
			array(
				'q_en'     => 'Are your Story Highlights organised with clear names like About, Results, Classes and FAQs?',
				'q_ur'     => 'کیا اسٹوری ہائی لائٹس واضح ناموں سے ترتیب دی گئی ہیں، جیسے تعارف، نتائج، کلاسز اور سوالات؟',
				'title_en' => 'Use Highlights as your mini website',
				'title_ur' => 'ہائی لائٹس کو اپنی چھوٹی ویب سائٹ بنائیں',
				'steps_en' => array(
					'Create 4 to 6 Highlights: About me, Results, Classes or fees, Free tips, FAQs.',
					'Use matching cover icons in your brand colours.',
					'Update them every month so old information is removed.',
				),
				'steps_ur' => array(
					'چار سے چھ ہائی لائٹس بنائیں: میرا تعارف، نتائج، کلاسز یا فیس، مفت ٹپس، سوالات۔',
					'اپنے برانڈ کے رنگوں میں ایک جیسے کور آئیکن لگائیں۔',
					'ہر مہینے انہیں اپ ڈیٹ کریں تاکہ پرانی معلومات ہٹ جائے۔',
				),
				'tip_en'   => 'Parents check Highlights before they message, so answer their common questions there.',
				'tip_ur'   => 'والدین میسج کرنے سے پہلے ہائی لائٹس دیکھتے ہیں، اس لیے ان کے عام سوالوں کے جواب وہیں دیں۔',
				'tool_en'  => '<em>Tool idea:</em> Canva Instagram Highlight cover set.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> Canva انسٹاگرام ہائی لائٹ کور سیٹ۔',
			),
			array(
				'q_en'     => 'Does your profile grid look consistent, with your best 3 posts pinned at the top?',
				'q_ur'     => 'کیا پروفائل گرڈ یکساں نظر آتا ہے، اور آپ کی بہترین 3 پوسٹس اوپر پن ہیں؟',
				'title_en' => 'Make your profile grid work for you',
				'title_ur' => 'پروفائل گرڈ کو مؤثر بنائیں',
				'steps_en' => array(
					'Pin 3 posts: an introduction, a student result and your current class or offer.',
					'Use the same 2 or 3 brand colours and fonts across posts.',
					'Check how covers look in the grid before posting.',
				),
				'steps_ur' => array(
					'تین پوسٹس پن کریں: تعارف، کسی طالب علم کا نتیجہ، اور موجودہ کلاس یا آفر۔',
					'تمام پوسٹس میں وہی دو تین برانڈ رنگ اور فونٹ استعمال کریں۔',
					'پوسٹ کرنے سے پہلے دیکھیں کہ کور گرڈ میں کیسا لگتا ہے۔',
				),
				'tip_en'   => 'New visitors decide to follow within seconds of seeing your grid.',
				'tip_ur'   => 'نئے لوگ گرڈ دیکھتے ہی چند سیکنڈ میں فالو کرنے کا فیصلہ کرتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> Canva brand kit with your colours and fonts.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> اپنے رنگوں اور فونٹس کے ساتھ Canva برانڈ کٹ۔',
			),
			array(
				'q_en'     => 'Do you post carousel lessons that students want to save, with a strong first slide and a clear last slide?',
				'q_ur'     => 'کیا آپ کیروسل اسباق پوسٹ کرتے ہیں جنہیں طلبہ محفوظ کرنا چاہیں، جن کی پہلی سلائیڈ مضبوط اور آخری واضح ہو؟',
				'title_en' => 'Teach with save-worthy carousels',
				'title_ur' => 'محفوظ کرنے کے قابل کیروسل بنائیں',
				'steps_en' => array(
					'Slide 1: a question or promise, such as "5 grammar mistakes that cost marks".',
					'Middle slides: one idea per slide with an example.',
					'Last slide: a summary and a call to action like "Save this for your exam".',
				),
				'steps_ur' => array(
					'پہلی سلائیڈ: سوال یا وعدہ، مثلاً "گرامر کی 5 غلطیاں جو نمبر کٹواتی ہیں"۔',
					'درمیانی سلائیڈز: ہر سلائیڈ پر ایک بات اور ایک مثال۔',
					'آخری سلائیڈ: خلاصہ اور دعوت، جیسے "امتحان کے لیے اسے محفوظ کر لیں"۔',
				),
				'tip_en'   => 'Saves and shares tell Instagram your post is useful, so it reaches more students.',
				'tip_ur'   => 'سیو اور شیئر سے انسٹاگرام سمجھتا ہے کہ پوسٹ مفید ہے، اس لیے وہ زیادہ طلبہ تک پہنچتی ہے۔',
				'tool_en'  => '<em>Tool idea:</em> Canva carousel template (portrait 4:5 or 3:4).',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> Canva کیروسل ٹیمپلیٹ (عمودی 4:5 یا 3:4)۔',
				'prompt_en' => 'Create a 7-slide Instagram carousel on [topic] for [class level]. Slide 1 is a hook, slides 2 to 6 have one point and one example each, slide 7 is a summary with a call to save and follow.',
				'prompt_ur' => '[کلاس لیول] کے لیے [موضوع] پر 7 سلائیڈ کا انسٹاگرام کیروسل بنائیں۔ پہلی سلائیڈ توجہ کھینچنے والی ہو، سلائیڈ 2 سے 6 میں ہر ایک میں ایک نکتہ اور ایک مثال ہو، اور ساتویں سلائیڈ میں خلاصہ اور محفوظ کرنے اور فالو کرنے کی دعوت ہو۔',
			),
			array(
				'q_en'     => 'Do you post short Reels that teach one thing and hook viewers in the first 3 seconds?',
				'q_ur'     => 'کیا آپ مختصر ریلز بناتے ہیں جو ایک چیز سکھائیں اور پہلے 3 سیکنڈ میں توجہ کھینچ لیں؟',
				'title_en' => 'Plan Reels that teach fast',
				'title_ur' => 'جلدی سکھانے والی ریلز بنائیں',
				'steps_en' => array(
					'Open with the problem on screen, for example "Still confused by tenses?".',
					'Teach one tip in under 60 seconds, with large on-screen text.',
					'Turn on captions and end with "Follow for part 2".',
				),
				'steps_ur' => array(
					'شروع میں مسئلہ اسکرین پر دکھائیں، مثلاً "ابھی تک ٹینسز میں الجھن ہے؟"۔',
					'ساٹھ سیکنڈ سے کم میں ایک ٹپ سکھائیں، اسکرین پر بڑا ٹیکسٹ ہو۔',
					'کیپشنز آن کریں اور آخر میں کہیں "حصہ 2 کے لیے فالو کریں"۔',
				),
				'tip_en'   => 'Many people watch without sound, so on-screen text and captions are essential.',
				'tip_ur'   => 'بہت لوگ آواز کے بغیر دیکھتے ہیں، اس لیے اسکرین ٹیکسٹ اور کیپشنز ضروری ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> Instagram Reels editor or CapCut.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> انسٹاگرام ریلز ایڈیٹر یا CapCut۔',
			),
			array(
				'q_en'     => 'Do you use Stories daily with polls, quizzes or question stickers to talk with students?',
				'q_ur'     => 'کیا آپ روزانہ اسٹوریز میں پول، کوئز یا سوال والے اسٹیکر استعمال کر کے طلبہ سے بات کرتے ہیں؟',
				'title_en' => 'Build connection with interactive Stories',
				'title_ur' => 'انٹرایکٹو اسٹوریز سے تعلق بنائیں',
				'steps_en' => array(
					'Post a quick quiz sticker on the topic of the week.',
					'Use the question sticker to collect doubts, then answer them in the next Stories.',
					'Share a behind-the-scenes moment, like preparing notes, to feel more personal.',
				),
				'steps_ur' => array(
					'ہفتے کے موضوع پر ایک فوری کوئز اسٹیکر لگائیں۔',
					'سوال والے اسٹیکر سے طلبہ کے سوالات جمع کریں، پھر اگلی اسٹوریز میں ان کے جواب دیں۔',
					'پسِ پردہ لمحہ دکھائیں، جیسے نوٹس تیار کرنا، تاکہ تعلق ذاتی محسوس ہو۔',
				),
				'tip_en'   => 'People who reply to your Stories are often the ones who later join your classes.',
				'tip_ur'   => 'جو لوگ اسٹوریز کا جواب دیتے ہیں، اکثر وہی بعد میں کلاس میں شامل ہوتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> Instagram Story stickers: Poll, Quiz, Questions.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> انسٹاگرام اسٹوری اسٹیکرز: پول، کوئز، سوالات۔',
			),
			array(
				'q_en'     => 'Do you share student results and feedback, with permission, at least once a week?',
				'q_ur'     => 'کیا آپ ہفتے میں کم از کم ایک بار، اجازت کے ساتھ، طلبہ کے نتائج اور رائے شیئر کرتے ہیں؟',
				'title_en' => 'Show proof that builds trust',
				'title_ur' => 'اعتماد بڑھانے والا ثبوت دکھائیں',
				'steps_en' => array(
					'Ask students or parents for permission before sharing any message or result.',
					'Hide names and phone numbers unless they agree to be shown.',
					'Turn one result into a short before-and-after story post.',
				),
				'steps_ur' => array(
					'کوئی بھی میسج یا نتیجہ شیئر کرنے سے پہلے طالب علم یا والدین سے اجازت لیں۔',
					'نام اور فون نمبر چھپائیں، جب تک وہ دکھانے پر راضی نہ ہوں۔',
					'ایک نتیجے کو پہلے اور بعد والی مختصر کہانی کی پوسٹ میں بدلیں۔',
				),
				'tip_en'   => 'Real feedback from parents persuades other parents more than any advert.',
				'tip_ur'   => 'والدین کی حقیقی رائے دوسرے والدین کو کسی بھی اشتہار سے زیادہ قائل کرتی ہے۔',
				'tool_en'  => '<em>Tool idea:</em> Testimonial carousel template.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ٹیسٹی مونیل کیروسل ٹیمپلیٹ۔',
			),
			array(
				'q_en'     => 'Do you review Instagram Insights monthly and reply to comments and messages within a day?',
				'q_ur'     => 'کیا آپ ہر مہینے انسٹاگرام Insights دیکھتے ہیں اور ایک دن کے اندر کمنٹس اور میسجز کا جواب دیتے ہیں؟',
				'title_en' => 'Grow with Insights and fast replies',
				'title_ur' => 'Insights اور جلد جواب سے آگے بڑھیں',
				'steps_en' => array(
					'Note which posts got the most saves, shares and reach from non-followers.',
					'Make more of the top format and drop what is not working.',
					'Set saved replies for common questions such as fees, timings and class levels.',
				),
				'steps_ur' => array(
					'نوٹ کریں کہ کن پوسٹس کو سب سے زیادہ سیو، شیئر اور غیر فالوورز تک رسائی ملی۔',
					'کامیاب فارمیٹ زیادہ بنائیں اور جو کام نہیں کر رہا اسے چھوڑ دیں۔',
					'فیس، اوقات اور کلاس لیول جیسے عام سوالوں کے لیے محفوظ جوابات بنائیں۔',
				),
				'tip_en'   => 'A quick, polite reply often decides whether a parent books a class.',
				'tip_ur'   => 'جلد اور شائستہ جواب اکثر طے کرتا ہے کہ والدین کلاس بک کریں گے یا نہیں۔',
				'tool_en'  => '<em>Tool idea:</em> Instagram Insights and saved replies in messages.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> انسٹاگرام Insights اور میسجز میں محفوظ جوابات۔',
			),
		);
	}

	/**
	 * TikTok starter content.
	 *
	 * @return array
	 */
	private static function tiktok_rows() {
		return array(
			array(
				'q_en'     => 'Are your TikTok username and display name short, easy to remember and linked to your subject?',
				'q_ur'     => 'کیا آپ کا ٹک ٹاک یوزر نیم اور ڈسپلے نیم مختصر، یاد رکھنے میں آسان اور مضمون سے جڑا ہوا ہے؟',
				'title_en' => 'Choose a memorable teacher name',
				'title_ur' => 'یاد رہنے والا ٹیچر نام رکھیں',
				'steps_en' => array(
					'Use the same @username as your other platforms if it is available.',
					'Put your subject in the display name, for example "Mr Ali | Chemistry".',
					'Avoid underscores and numbers that are hard to remember.',
				),
				'steps_ur' => array(
					'اگر دستیاب ہو تو دوسرے پلیٹ فارمز والا @یوزر نیم ہی رکھیں۔',
					'ڈسپلے نیم میں مضمون لکھیں، مثلاً "سر علی | کیمسٹری"۔',
					'انڈر اسکور اور ایسے نمبروں سے بچیں جو یاد نہ رہیں۔',
				),
				'tip_en'   => 'Students often share your name by word of mouth, so make it easy to say.',
				'tip_ur'   => 'طلبہ اکثر زبانی آپ کا نام بتاتے ہیں، اس لیے اسے بولنے میں آسان رکھیں۔',
				'tool_en'  => '<em>Tool idea:</em> TikTok, Edit profile.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ٹک ٹاک، ایڈٹ پروفائل۔',
			),
			array(
				'q_en'     => 'Does your profile photo show your face, and does your short bio say what students will learn from you?',
				'q_ur'     => 'کیا پروفائل تصویر میں آپ کا چہرہ ہے، اور مختصر بایو بتاتا ہے کہ طلبہ آپ سے کیا سیکھیں گے؟',
				'title_en' => 'Write an 80-character bio',
				'title_ur' => '80 حروف کا بایو لکھیں',
				'steps_en' => array(
					'Use a bright, close photo of your face; you can also add a short profile video.',
					'In the bio, say the subject, class level and how often you post.',
					'Add one call to action, such as "Daily maths tricks, follow to pass".',
				),
				'steps_ur' => array(
					'چہرے کی روشن اور قریب سے لی گئی تصویر لگائیں، چاہیں تو مختصر پروفائل ویڈیو بھی لگا سکتے ہیں۔',
					'بایو میں مضمون، کلاس لیول اور پوسٹ کرنے کی باقاعدگی لکھیں۔',
					'ایک دعوت شامل کریں، جیسے "روزانہ ریاضی کے ٹرکس، کامیابی کے لیے فالو کریں"۔',
				),
				'tip_en'   => 'TikTok bios are short, so every word must tell students why to follow.',
				'tip_ur'   => 'ٹک ٹاک کا بایو مختصر ہوتا ہے، اس لیے ہر لفظ بتائے کہ طلبہ کیوں فالو کریں۔',
				'tool_en'  => '<em>Tool idea:</em> 80-character bio checklist: subject, level, frequency, call to action.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> 80 حروف بایو چیک لسٹ: مضمون، لیول، باقاعدگی، دعوت۔',
				'prompt_en' => 'Write 5 TikTok bios under 80 characters for a [subject] teacher for [class level]. Each should say what students learn and end with a reason to follow.',
				'prompt_ur' => 'ایک [مضمون] کے استاد کے لیے، جو [کلاس لیول] کو پڑھاتے ہیں، 80 حروف سے کم کے 5 ٹک ٹاک بایو لکھیں۔ ہر ایک بتائے کہ طلبہ کیا سیکھیں گے اور آخر میں فالو کرنے کی وجہ دے۔',
			),
			array(
				'q_en'     => 'Have you pinned 3 videos that introduce you, show your best lesson and share a student result?',
				'q_ur'     => 'کیا آپ نے 3 ویڈیوز پن کی ہیں جو آپ کا تعارف، بہترین سبق اور کسی طالب علم کا نتیجہ دکھائیں؟',
				'title_en' => 'Pin videos that welcome new followers',
				'title_ur' => 'نئے فالوورز کے لیے ویڈیوز پن کریں',
				'steps_en' => array(
					'Record a 30 second introduction: who you are, who you teach, what they get.',
					'Pin your most watched or most helpful lesson.',
					'Pin one video with a student result or parent feedback, shared with permission.',
				),
				'steps_ur' => array(
					'تیس سیکنڈ کا تعارف بنائیں: آپ کون ہیں، کسے پڑھاتے ہیں، انہیں کیا ملے گا۔',
					'سب سے زیادہ دیکھا گیا یا سب سے مفید سبق پن کریں۔',
					'اجازت لے کر کسی طالب علم کے نتیجے یا والدین کی رائے والی ایک ویڈیو پن کریں۔',
				),
				'tip_en'   => 'Pinned videos are the first thing a new visitor watches on your profile.',
				'tip_ur'   => 'پن کی ہوئی ویڈیوز وہ پہلی چیز ہیں جو نیا آنے والا آپ کی پروفائل پر دیکھتا ہے۔',
				'tool_en'  => '<em>Tool idea:</em> TikTok video menu, Pin.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ٹک ٹاک ویڈیو مینو، پن۔',
			),
			array(
				'q_en'     => 'Do your videos grab attention in the first 2 seconds with a question or a common mistake?',
				'q_ur'     => 'کیا آپ کی ویڈیوز پہلے 2 سیکنڈ میں کسی سوال یا عام غلطی کے ذریعے توجہ کھینچتی ہیں؟',
				'title_en' => 'Write stronger hooks',
				'title_ur' => 'زیادہ مضبوط آغاز لکھیں',
				'steps_en' => array(
					'Start with a direct question, for example "Can you solve this in 10 seconds?".',
					'Or show a common mistake on screen and say "Most students get this wrong".',
					'Skip greetings and introductions at the start; teach first.',
				),
				'steps_ur' => array(
					'براہِ راست سوال سے شروع کریں، مثلاً "کیا آپ یہ 10 سیکنڈ میں حل کر سکتے ہیں؟"۔',
					'یا اسکرین پر عام غلطی دکھا کر کہیں "زیادہ تر طلبہ یہاں غلطی کرتے ہیں"۔',
					'شروع میں سلام اور تعارف چھوڑ دیں، پہلے سکھائیں۔',
				),
				'tip_en'   => 'If viewers scroll away in the first seconds, TikTok shows the video to fewer people.',
				'tip_ur'   => 'اگر ناظرین شروع کے سیکنڈز میں آگے بڑھ جائیں تو ٹک ٹاک ویڈیو کم لوگوں کو دکھاتا ہے۔',
				'tool_en'  => '<em>Tool idea:</em> Hook bank: 20 question and mistake openers for your subject.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ہُک بینک: اپنے مضمون کے لیے سوال اور غلطی والے 20 آغاز۔',
				'prompt_en' => 'Give me 10 TikTok hooks for a video teaching [topic] to [class level]. Each hook must be one short sentence that starts with a question or a common mistake.',
				'prompt_ur' => '[کلاس لیول] کو [موضوع] سکھانے والی ویڈیو کے لیے 10 ٹک ٹاک ہُک دیں۔ ہر ہُک ایک مختصر جملہ ہو جو سوال یا عام غلطی سے شروع ہو۔',
			),
			array(
				'q_en'     => 'Does each video teach just one idea, with large on-screen text and captions turned on?',
				'q_ur'     => 'کیا ہر ویڈیو صرف ایک بات سکھاتی ہے، اسکرین پر بڑا ٹیکسٹ ہے، اور کیپشنز آن ہیں؟',
				'title_en' => 'Keep each video focused and readable',
				'title_ur' => 'ہر ویڈیو کو مرکوز اور پڑھنے کے قابل رکھیں',
				'steps_en' => array(
					'Choose one rule, formula or word per video.',
					'Write the key point in large text that stays clear of the buttons on the right and the caption at the bottom.',
					'Turn on auto captions and correct any wrong words before posting.',
				),
				'steps_ur' => array(
					'ہر ویڈیو میں ایک اصول، فارمولا یا لفظ چنیں۔',
					'اہم نکتہ بڑے ٹیکسٹ میں لکھیں جو دائیں طرف کے بٹنوں اور نیچے کے کیپشن سے دور رہے۔',
					'آٹو کیپشنز آن کریں اور پوسٹ سے پہلے غلط الفاظ درست کریں۔',
				),
				'tip_en'   => 'Short, focused videos get watched to the end, and that helps them reach more students.',
				'tip_ur'   => 'مختصر اور مرکوز ویڈیوز آخر تک دیکھی جاتی ہیں، اور اس سے وہ زیادہ طلبہ تک پہنچتی ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> TikTok editor text and auto captions, or CapCut.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ٹک ٹاک ایڈیٹر کا ٹیکسٹ اور آٹو کیپشنز، یا CapCut۔',
			),
			array(
				'q_en'     => 'Do you post in repeatable series, such as "Formula of the day, Part 1, 2, 3"?',
				'q_ur'     => 'کیا آپ دہرائی جانے والی سیریز میں پوسٹ کرتے ہیں، جیسے "آج کا فارمولا، حصہ 1، 2، 3"؟',
				'title_en' => 'Create a series students return for',
				'title_ur' => 'ایسی سیریز بنائیں جس کے لیے طلبہ واپس آئیں',
				'steps_en' => array(
					'Pick 2 or 3 series formats, such as daily vocabulary, exam tricks or myth versus fact.',
					'Use the same title text and opening line in each part.',
					'Group the parts into a playlist on your profile if the option is available to you.',
				),
				'steps_ur' => array(
					'دو یا تین سیریز فارمیٹ چنیں، جیسے روزانہ ووکیبلری، امتحانی ٹرکس یا غلط فہمی بمقابلہ حقیقت۔',
					'ہر حصے میں ایک جیسا عنوان اور پہلا جملہ رکھیں۔',
					'اگر آپ کے اکاؤنٹ پر آپشن موجود ہو تو تمام حصوں کو پروفائل پر ایک پلے لسٹ میں رکھیں۔',
				),
				'tip_en'   => 'A numbered series gives viewers a reason to follow so they do not miss the next part.',
				'tip_ur'   => 'نمبر والی سیریز ناظرین کو فالو کرنے کی وجہ دیتی ہے تاکہ اگلا حصہ نہ چھوٹے۔',
				'tool_en'  => '<em>Tool idea:</em> 30-day series planner sheet.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> تیس دن کی سیریز پلانر شیٹ۔',
			),
			array(
				'q_en'     => 'Do you post on a regular schedule at the times your followers are most active?',
				'q_ur'     => 'کیا آپ باقاعدہ شیڈول کے مطابق ان اوقات میں پوسٹ کرتے ہیں جب آپ کے فالوورز سب سے زیادہ ایکٹیو ہوتے ہیں؟',
				'title_en' => 'Set a posting rhythm you can keep',
				'title_ur' => 'ایسی پوسٹنگ روٹین بنائیں جو نبھا سکیں',
				'steps_en' => array(
					'Choose a number you can keep, such as 3 to 5 videos a week.',
					'Check follower activity in TikTok analytics to find your best hours.',
					'Record several videos in one sitting and schedule them ahead.',
				),
				'steps_ur' => array(
					'اتنی تعداد چنیں جو نبھا سکیں، جیسے ہفتے میں 3 سے 5 ویڈیوز۔',
					'ٹک ٹاک اینالیٹکس میں فالوورز کی سرگرمی دیکھ کر بہترین اوقات معلوم کریں۔',
					'ایک ہی نشست میں کئی ویڈیوز ریکارڈ کریں اور پہلے سے شیڈول کریں۔',
				),
				'tip_en'   => 'Steady posting beats a burst of videos followed by weeks of silence.',
				'tip_ur'   => 'باقاعدہ پوسٹنگ، ایک ساتھ بہت سی ویڈیوز اور پھر ہفتوں کی خاموشی سے بہتر ہے۔',
				'tool_en'  => '<em>Tool idea:</em> TikTok Studio or the scheduler in TikTok on desktop.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ٹک ٹاک اسٹوڈیو یا ڈیسک ٹاپ پر ٹک ٹاک کا شیڈولر۔',
			),
			array(
				'q_en'     => 'Do you answer student questions with video replies, Duets or Stitches?',
				'q_ur'     => 'کیا آپ طلبہ کے سوالوں کا جواب ویڈیو ریپلائی، ڈوئٹ یا اسٹچ کے ذریعے دیتے ہیں؟',
				'title_en' => 'Turn comments into lessons',
				'title_ur' => 'کمنٹس کو اسباق میں بدلیں',
				'steps_en' => array(
					'Reply to a good question in the comments with a short video answer.',
					'Stitch a popular but wrong study tip and correct it politely.',
					'Thank the student by name only if they are happy to be mentioned.',
				),
				'steps_ur' => array(
					'کمنٹس میں کسی اچھے سوال کا جواب مختصر ویڈیو کے ذریعے دیں۔',
					'کسی مشہور مگر غلط اسٹڈی ٹپ کو اسٹچ کر کے شائستگی سے درست کریں۔',
					'طالب علم کا نام لے کر شکریہ صرف تب ادا کریں جب وہ اس پر خوش ہو۔',
				),
				'tip_en'   => 'Video replies show you listen, and they give you ready-made ideas for new content.',
				'tip_ur'   => 'ویڈیو جواب دکھاتے ہیں کہ آپ سنتے ہیں، اور نئے مواد کے لیے تیار آئیڈیاز بھی دیتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> TikTok reply with video, Duet and Stitch.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ٹک ٹاک پر ویڈیو سے جواب، ڈوئٹ اور اسٹچ۔',
			),
			array(
				'q_en'     => 'Do you protect student privacy and keep your content professional for parents and your school?',
				'q_ur'     => 'کیا آپ طلبہ کی پرائیویسی کا خیال رکھتے ہیں اور مواد کو والدین اور اسکول کے لیے پروفیشنل رکھتے ہیں؟',
				'title_en' => 'Stay safe and professional',
				'title_ur' => 'محفوظ اور پروفیشنل رہیں',
				'steps_en' => array(
					'Never show students faces, names or school uniforms without written permission from parents.',
					'Check your school rules on social media before filming in class.',
					'Avoid trends, sounds or jokes that do not fit a teacher image.',
				),
				'steps_ur' => array(
					'والدین کی تحریری اجازت کے بغیر کبھی طلبہ کے چہرے، نام یا اسکول یونیفارم نہ دکھائیں۔',
					'کلاس میں ویڈیو بنانے سے پہلے اسکول کے سوشل میڈیا کے اصول دیکھ لیں۔',
					'ایسے ٹرینڈز، آوازوں یا مذاق سے بچیں جو استاد کے وقار کے مطابق نہ ہوں۔',
				),
				'tip_en'   => 'Parents follow teachers they trust; one careless video can undo months of work.',
				'tip_ur'   => 'والدین ان اساتذہ کو فالو کرتے ہیں جن پر بھروسہ ہو، ایک لاپروا ویڈیو مہینوں کی محنت ضائع کر سکتی ہے۔',
				'tool_en'  => '<em>Tool idea:</em> Simple parent consent form for photos and videos.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> تصاویر اور ویڈیوز کے لیے والدین کا سادہ اجازت نامہ۔',
			),
			array(
				'q_en'     => 'Do you check TikTok analytics and guide interested viewers to your full classes or other channels?',
				'q_ur'     => 'کیا آپ ٹک ٹاک اینالیٹکس دیکھتے ہیں اور دلچسپی رکھنے والے ناظرین کو اپنی مکمل کلاسز یا دوسرے چینلز تک لے جاتے ہیں؟',
				'title_en' => 'Measure, then move viewers to deeper learning',
				'title_ur' => 'جانچیں، پھر ناظرین کو گہری پڑھائی تک لے جائیں',
				'steps_en' => array(
					'Check average watch time and how many viewers watched the full video.',
					'Make more videos like the ones with the highest completion and shares.',
					'Mention where to find full lessons, such as your YouTube channel or class link in your profile.',
				),
				'steps_ur' => array(
					'اوسط واچ ٹائم اور یہ دیکھیں کہ کتنے ناظرین نے پوری ویڈیو دیکھی۔',
					'جن ویڈیوز کو سب سے زیادہ مکمل دیکھا اور شیئر کیا گیا، ان جیسی مزید بنائیں۔',
					'بتائیں کہ مکمل اسباق کہاں ملیں گے، جیسے آپ کا یوٹیوب چینل یا پروفائل میں کلاس کا لنک۔',
				),
				'tip_en'   => 'TikTok is where students discover you; your classes are where they stay.',
				'tip_ur'   => 'ٹک ٹاک پر طلبہ آپ کو دریافت کرتے ہیں، اور آپ کی کلاسز میں وہ ٹھہرتے ہیں۔',
				'tool_en'  => '<em>Tool idea:</em> TikTok Studio analytics, monthly review sheet.',
				'tool_ur'  => '<em>ٹول آئیڈیا:</em> ٹک ٹاک اسٹوڈیو اینالیٹکس، ماہانہ ریویو شیٹ۔',
			),
		);
	}
}
