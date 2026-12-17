<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            [
                'title' => 'Kiến thức chung về súng AK',
                'slug' => 'kien-thuc-chung',
                'description' => 'Tìm hiểu lịch sử hình thành, đặc điểm nhận biết và vị trí của súng AK trong chương trình giáo dục, huấn luyện.',
                'duration' => 30,
                'sort_order' => 1,
                'topics' => [
                    [
                        'title' => 'Lịch sử hình thành và phát triển',
                        'slug' => 'lich-su-hinh-thanh',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Nắm được nguồn gốc tên gọi AK, nhân vật gắn với quá trình thiết kế và một số mốc lịch sử cơ bản.

1. Nguồn gốc tên gọi

AK là chữ viết tắt của cụm từ Avtomat Kalashnikova, gắn với tên nhà thiết kế Mikhail Timofeyevich Kalashnikov. Con số 47 trong tên gọi AK-47 gắn với năm thiết kế được biết đến rộng rãi của mẫu súng này.

2. Quá trình hình thành

Mẫu AK được phát triển tại Liên Xô trong giai đoạn sau Chiến tranh thế giới thứ hai. Sau quá trình nghiên cứu, thử nghiệm và hoàn thiện, mẫu súng được quân đội Liên Xô tiếp nhận vào năm 1949.

3. Quá trình phát triển

Từ mẫu AK ban đầu, nhiều biến thể và dòng súng thuộc họ Kalashnikov đã xuất hiện tại nhiều quốc gia. Các phiên bản có thể khác nhau về hình dáng, vật liệu, cấu hình và một số đặc điểm kỹ thuật.

4. Ý nghĩa lịch sử

AK trở thành một trong những mẫu súng bộ binh được biết đến rộng rãi trên thế giới. Việc tìm hiểu lịch sử giúp người học có kiến thức nền tảng, phân biệt tên gọi và tránh nhầm lẫn giữa các phiên bản.

GHI NHỚ

- AK gắn với tên nhà thiết kế Mikhail Kalashnikov.
- Mẫu AK được Liên Xô tiếp nhận vào năm 1949.
- AK-47, AKM và AK-74 là những tên gọi thuộc các giai đoạn, dòng phát triển khác nhau.
- Thông tin lịch sử không thay thế tài liệu huấn luyện chính thức của đơn vị.
TEXT,
                    ],
                    [
                        'title' => 'Đặc điểm nhận biết tổng quát',
                        'slug' => 'dac-diem-nhan-biet',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Nhận biết súng AK ở mức độ tổng quan qua hình ảnh, hình dáng và các nhóm bộ phận bên ngoài.

1. Nhận biết bằng hình dáng tổng thể

Súng AK thường có cấu trúc dạng súng trường cá nhân, với các nhóm bộ phận bố trí dọc theo thân súng. Hình ảnh minh họa trong bài học cần thể hiện rõ hình dáng tổng thể và các bộ phận bên ngoài.

2. Nhận biết qua vật liệu và hình thức

Tùy từng phiên bản, một số bộ phận bên ngoài có thể được chế tạo từ kim loại, gỗ hoặc vật liệu tổng hợp. Vì vậy, màu sắc và vật liệu không phải căn cứ duy nhất để xác định một phiên bản.

3. Phân biệt các phiên bản

Các mẫu thuộc họ AK có thể có sự khác nhau về hình thức báng, ốp tay, vật liệu chế tạo và một số chi tiết bên ngoài. Khi học tập, cần căn cứ vào tài liệu, hình ảnh và mẫu vật do đơn vị cung cấp.

4. Yêu cầu khi quan sát

Người học chỉ quan sát hình ảnh hoặc mô hình học tập được phê duyệt. Không tự ý cầm, kiểm tra hoặc tiếp xúc với vũ khí thật khi chưa có sự cho phép và hướng dẫn của cán bộ phụ trách.

GHI NHỚ

- Học nhận biết bằng hình ảnh tổng thể trước.
- Không kết luận phiên bản chỉ dựa vào màu sắc.
- Đối chiếu hình ảnh với tài liệu huấn luyện chính thức.
TEXT,
                    ],
                    [
                        'title' => 'Vai trò trong chương trình huấn luyện',
                        'slug' => 'vai-tro-trong-huan-luyen',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Hiểu mục đích của việc học kiến thức chung về súng AK trong chương trình huấn luyện chiến sĩ mới.

1. Trang bị kiến thức nền tảng

Bài học giúp chiến sĩ mới làm quen với tên gọi, lịch sử, đặc điểm nhận biết và các thuật ngữ cơ bản có liên quan.

2. Hình thành ý thức trách nhiệm

Vũ khí là trang bị quân sự có yêu cầu quản lý và bảo đảm an toàn nghiêm ngặt. Mỗi quân nhân cần có ý thức chấp hành mệnh lệnh, nội quy và quy định của đơn vị.

3. Kết hợp lý thuyết với giáo dục kỷ luật

Học tập không chỉ nhằm ghi nhớ kiến thức mà còn góp phần xây dựng tác phong nghiêm túc, tinh thần trách nhiệm và ý thức tổ chức kỷ luật.

4. Phương pháp học tập

Người học cần đọc nội dung, quan sát hình ảnh được cung cấp, ghi chép những điểm quan trọng và trao đổi với cán bộ huấn luyện khi có nội dung chưa rõ.

GHI NHỚ

Học lý thuyết là bước chuẩn bị kiến thức. Mọi nội dung thực hành liên quan đến vũ khí phải được thực hiện theo chương trình và sự hướng dẫn trực tiếp của cán bộ có thẩm quyền.
TEXT,
                    ],
                ],
            ],
            [
                'title' => 'Nhận biết cấu tạo súng AK',
                'slug' => 'cau-tao-sung-ak',
                'description' => 'Quan sát hình ảnh tổng thể, nhận diện tên gọi và tìm hiểu vai trò khái quát của các nhóm bộ phận bên ngoài.',
                'duration' => 35,
                'sort_order' => 2,
                'topics' => [
                    [
                        'title' => 'Tổng quan cấu trúc bên ngoài',
                        'slug' => 'tong-quan-cau-truc',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Nhận biết bố cục tổng thể của súng AK qua hình ảnh hoặc mô hình trực quan.

1. Quan sát tổng thể

Hình ảnh học tập nên trình bày súng ở góc nhìn bên cạnh, trên nền đơn giản, có chú thích rõ ràng. Người học tập trung nhận biết hình dáng và vị trí tương đối của các nhóm bộ phận bên ngoài.

2. Các nhóm bộ phận nhận biết

Ở mức độ khái quát, có thể phân chia hình ảnh thành các nhóm:
- Nhóm thân và các chi tiết bao ngoài.
- Nhóm báng và bộ phận tì vai.
- Nhóm ốp tay và các chi tiết bảo vệ bên ngoài.
- Nhóm hộp tiếp đạn.
- Nhóm các chi tiết quan sát bên ngoài khác.

Tên gọi cụ thể và cách phân loại phải đối chiếu tài liệu kỹ thuật, giáo trình được đơn vị phê duyệt.

3. Cách học bằng hình ảnh

Quan sát toàn bộ hình trước, sau đó xem từng nhãn chú thích. Ghi lại tên gọi và vị trí tương đối theo tài liệu. Không suy đoán chức năng của một chi tiết khi chưa có nội dung giải thích chính thức.

GHI NHỚ

Mục đích của bài này là nhận diện hình ảnh và tên gọi ở mức kiến thức chung, không phải hướng dẫn tháo lắp hoặc vận hành vũ khí.
TEXT,
                    ],
                    [
                        'title' => 'Nhận diện các bộ phận bên ngoài',
                        'slug' => 'nhan-dien-bo-phan',
                        'duration' => 15,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Ghi nhớ tên gọi của những nhóm bộ phận bên ngoài thông qua hình ảnh có chú thích.

1. Báng súng

Là nhóm chi tiết bên ngoài nằm ở phía sau của mẫu súng. Hình thức báng có thể khác nhau tùy phiên bản và vật liệu chế tạo.

2. Ốp tay

Là nhóm chi tiết bao ngoài ở khu vực phía trước thân súng. Hình thức và vật liệu của ốp tay có thể thay đổi theo từng mẫu.

3. Thân súng

Là khu vực trung tâm trong hình ảnh tổng thể, nơi tập trung nhiều chi tiết cấu thành. Khi học, cần dùng sơ đồ chú thích được phê duyệt để nhận diện đúng tên gọi.

4. Hộp tiếp đạn

Là bộ phận bên ngoài có hình dáng dễ nhận thấy ở phía dưới thân súng. Bài học chỉ yêu cầu nhận biết tên gọi và hình ảnh.

5. Các chi tiết bên ngoài khác

Một số chi tiết như bộ phận ngắm, tay kéo hoặc vành bảo vệ cò có thể xuất hiện trong hình minh họa. Người học chỉ ghi nhớ tên gọi theo tài liệu, không thực hiện thao tác trên mẫu vật.

GHI NHỚ

Nên sử dụng một hình ảnh tổng thể có đánh số và một bảng chú giải tương ứng. Tên gọi trong ứng dụng cần thống nhất với giáo trình do đơn vị cung cấp.
TEXT,
                    ],
                    [
                        'title' => 'Vai trò khái quát của các nhóm bộ phận',
                        'slug' => 'vai-tro-nhom-bo-phan',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Hiểu ở mức khái quát vì sao các nhóm bộ phận bên ngoài được bố trí thành một hệ thống thống nhất.

1. Nhóm kết cấu và bảo vệ

Một số chi tiết có vai trò tạo hình, liên kết hoặc bảo vệ các khu vực bên ngoài của trang bị. Người học cần phân biệt tên gọi và nhóm chức năng theo tài liệu chính thức.

2. Nhóm hỗ trợ tư thế và tiếp xúc

Một số bộ phận bên ngoài được thiết kế để hỗ trợ việc tiếp xúc với người sử dụng trong điều kiện huấn luyện. Bài học không đi vào tư thế, cách cầm hoặc thao tác sử dụng.

3. Nhóm chứa và cấp đạn

Đây là nhóm có chức năng liên quan đến việc chứa đựng và cung cấp đạn theo thiết kế. Nội dung ở đây chỉ nhằm nhận diện khái niệm, không hướng dẫn nạp, tháo hoặc kiểm tra.

4. Nhóm chi tiết quan sát

Một số chi tiết được thiết kế phục vụ việc quan sát hoặc nhận biết trạng thái bên ngoài. Việc sử dụng thực tế thuộc nội dung huấn luyện riêng do cán bộ có thẩm quyền trực tiếp hướng dẫn.

GHI NHỚ

Không tự ý kiểm tra chức năng, tháo rời hoặc tác động lên bất kỳ bộ phận nào của vũ khí thật.
TEXT,
                    ],
                ],
            ],
            [
                'title' => 'Quy tắc an toàn',
                'slug' => 'quy-tac-an-toan',
                'description' => 'Xây dựng ý thức trách nhiệm, chấp hành nội quy và nhận biết nguy cơ mất an toàn trong huấn luyện.',
                'duration' => 30,
                'sort_order' => 3,
                'topics' => [
                    [
                        'title' => 'Trách nhiệm trong quản lý và học tập',
                        'slug' => 'trach-nhiem-quan-ly',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Nắm được trách nhiệm cá nhân khi tham gia hoạt động học tập, quản lý và huấn luyện có liên quan đến vũ khí.

1. Chấp hành sự phân công

Chỉ tham gia hoạt động theo kế hoạch, nhiệm vụ và sự phân công của cán bộ phụ trách. Không tự ý thay đổi vị trí, nhiệm vụ hoặc quy trình tổ chức huấn luyện.

2. Tuân thủ nội quy

Mỗi quân nhân phải nghiên cứu và chấp hành đầy đủ nội quy thao trường, khu vực học tập, khu vực quản lý trang bị và các quy định an toàn của đơn vị.

3. Không tự ý tiếp xúc

Không tự ý cầm, di chuyển, kiểm tra, tháo lắp hoặc tác động lên vũ khí, đạn và trang bị khi chưa được giao nhiệm vụ và hướng dẫn trực tiếp.

4. Báo cáo kịp thời

Khi phát hiện dấu hiệu bất thường, nguy cơ mất an toàn hoặc vi phạm nội quy, cần báo ngay cho cán bộ phụ trách để xử lý theo quy định.

GHI NHỚ

Kỷ luật, trách nhiệm và chấp hành mệnh lệnh là yêu cầu bắt buộc trong mọi hoạt động huấn luyện.
TEXT,
                    ],
                    [
                        'title' => 'Nhận biết nguy cơ mất an toàn',
                        'slug' => 'nguy-co-mat-an-toan',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Nhận biết những tình huống có thể dẫn đến mất an toàn trong khu vực huấn luyện.

1. Nguy cơ do thiếu tập trung

Đùa nghịch, mất tập trung, không chú ý hiệu lệnh hoặc tự ý thực hiện công việc ngoài nhiệm vụ đều có thể gây nguy hiểm.

2. Nguy cơ do không chấp hành quy định

Tự ý tiếp xúc với vũ khí, đạn, trang bị hoặc đi vào khu vực hạn chế khi chưa được phép là hành vi không được chấp nhận.

3. Nguy cơ do điều kiện môi trường

Thời tiết xấu, nền trơn trượt, tầm nhìn hạn chế hoặc khu vực có vật cản có thể ảnh hưởng đến an toàn của hoạt động huấn luyện.

4. Nguy cơ do thông tin không rõ ràng

Khi chưa hiểu mệnh lệnh, nội dung hướng dẫn hoặc ký hiệu cảnh báo, người học phải hỏi lại cán bộ phụ trách, không tự suy đoán.

GHI NHỚ

Không chủ quan, không tự ý xử lý tình huống vượt quá nhiệm vụ. Khi có nguy cơ mất an toàn, cần dừng hoạt động theo hiệu lệnh và báo cáo cán bộ phụ trách.
TEXT,
                    ],
                    [
                        'title' => 'Xử trí khi phát hiện tình huống bất thường',
                        'slug' => 'xu-tri-tinh-huong-bat-thuong',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Biết cách báo cáo và tuân thủ hướng dẫn của cán bộ khi phát hiện tình huống bất thường.

1. Giữ bình tĩnh

Không hoảng loạn, không tụ tập đông người và không tự ý tiếp cận khu vực có nguy cơ.

2. Báo cáo người có trách nhiệm

Thông báo ngay cho cán bộ phụ trách hoặc người chỉ huy gần nhất. Nêu rõ vị trí, dấu hiệu bất thường và tình trạng quan sát được.

3. Không tự ý xử lý

Không tự ý kiểm tra, di chuyển, tháo lắp hoặc can thiệp vào vũ khí, đạn hay trang bị có dấu hiệu bất thường.

4. Chấp hành hướng dẫn

Thực hiện đúng hiệu lệnh, hướng dẫn sơ tán, khoanh vùng hoặc các biện pháp bảo đảm an toàn do người có thẩm quyền tổ chức.

GHI NHỚ

Phát hiện sớm, báo cáo kịp thời và không tự ý can thiệp là những nguyên tắc quan trọng để hạn chế nguy cơ.
TEXT,
                    ],
                ],
            ],
            [
                'title' => 'Lý thuyết huấn luyện',
                'slug' => 'ly-thuyet-huan-luyen',
                'description' => 'Làm quen với thuật ngữ, khái niệm lý thuyết và yêu cầu học tập trong chương trình huấn luyện.',
                'duration' => 35,
                'sort_order' => 4,
                'topics' => [
                    [
                        'title' => 'Hệ thống thuật ngữ cơ bản',
                        'slug' => 'he-thong-thuat-ngu',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Làm quen với cách sử dụng thuật ngữ trong tài liệu huấn luyện.

1. Thuật ngữ chuyên môn

Trong giáo trình có thể xuất hiện các thuật ngữ về cấu tạo, nhận biết, an toàn, tổ chức huấn luyện và đánh giá kết quả.

2. Khái niệm và tên gọi

Một thuật ngữ có thể mang ý nghĩa chuyên môn cụ thể. Người học cần ghi nhớ đúng tên gọi, hiểu nội dung được giải thích trong giáo trình và không tự thay đổi cách hiểu.

3. Phân biệt thuật ngữ

Cần phân biệt giữa tên gọi bộ phận, khái niệm lý thuyết, yêu cầu an toàn và nội dung thực hành. Không sử dụng một khái niệm để thay thế cho khái niệm khác.

4. Phương pháp ghi nhớ

Nên lập bảng gồm ba cột: thuật ngữ, giải thích ngắn gọn và ví dụ minh họa trong tài liệu học tập.

GHI NHỚ

Khi gặp thuật ngữ chưa rõ, cần tra cứu giáo trình được phê duyệt hoặc hỏi cán bộ huấn luyện.
TEXT,
                    ],
                    [
                        'title' => 'Khái niệm về đường ngắm và đường ngắm cơ bản',
                        'slug' => 'khai-niem-duong-ngam',
                        'duration' => 15,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Nhận biết ý nghĩa của một số thuật ngữ lý thuyết được sử dụng trong giáo trình.

1. Khái niệm đường ngắm

Đường ngắm là thuật ngữ chuyên môn dùng trong lý thuyết huấn luyện bắn. Đây là một khái niệm có nội dung và cách giải thích cụ thể trong giáo trình chính thức.

2. Khái niệm đường ngắm cơ bản

Đường ngắm cơ bản là thuật ngữ được sử dụng để mô tả một trạng thái lý thuyết làm cơ sở cho nội dung giảng dạy tiếp theo. Người học cần ghi nhớ định nghĩa chính thức trong tài liệu của đơn vị.

3. Khái niệm đường ngắm đúng

Đường ngắm đúng là thuật ngữ lý thuyết có liên quan đến nội dung xác định đường ngắm theo yêu cầu của giáo trình. Cách xác định và thực hành thuộc nội dung huấn luyện chuyên môn do cán bộ có thẩm quyền trực tiếp hướng dẫn.

4. Yêu cầu học tập

Ứng dụng chỉ giới thiệu tên gọi và mục đích nhận biết thuật ngữ. Không sử dụng nội dung này để tự thực hành, điều chỉnh hoặc thực hiện thao tác ngắm bắn.

GHI NHỚ

Phải học đúng định nghĩa trong giáo trình chính thức. Phần thực hành chỉ được tiến hành tại buổi huấn luyện do cán bộ phụ trách tổ chức.
TEXT,
                    ],
                    [
                        'title' => 'Tác phong và phương pháp học tập',
                        'slug' => 'tac-phong-hoc-tap',
                        'duration' => 10,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Xây dựng phương pháp học tập nghiêm túc, khoa học và phù hợp với môi trường quân đội.

1. Chuẩn bị trước khi học

Đọc trước nội dung, chuẩn bị sổ ghi chép và nắm mục tiêu của từng bài học.

2. Chú ý nghe giảng

Tập trung theo dõi nội dung, ghi lại các thuật ngữ quan trọng và không làm việc riêng trong giờ học.

3. Chủ động trao đổi

Khi chưa hiểu, cần mạnh dạn trao đổi với cán bộ huấn luyện. Không tự tìm cách thực hành những nội dung chưa được hướng dẫn.

4. Ôn tập thường xuyên

Sau mỗi chủ đề, nên đọc lại phần ghi nhớ, trả lời câu hỏi ôn tập và tự đánh giá những nội dung còn chưa nắm chắc.

GHI NHỚ

Học tập có kế hoạch, nghiêm túc và thường xuyên sẽ giúp nâng cao chất lượng tiếp thu kiến thức.
TEXT,
                    ],
                ],
            ],
            [
                'title' => 'Mô phỏng trực quan 3D',
                'slug' => 'mo-phong-3d',
                'description' => 'Quan sát mô hình học tập, thay đổi góc nhìn và nhận diện hình ảnh các nhóm bộ phận bên ngoài.',
                'duration' => 20,
                'sort_order' => 5,
                'topics' => [
                    [
                        'title' => 'Làm quen với mô hình trực quan',
                        'slug' => 'lam-quen-mo-hinh',
                        'duration' => 7,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Biết cách sử dụng mô hình trực quan trong ứng dụng để hỗ trợ việc quan sát và ghi nhớ.

1. Mục đích mô phỏng

Mô hình 3D được xây dựng nhằm hỗ trợ người học quan sát hình dáng tổng thể và các nhóm chi tiết bên ngoài trong môi trường học tập an toàn.

2. Phạm vi mô hình

Mô hình phục vụ nhận diện hình ảnh, tên gọi và vị trí tương đối. Không mô phỏng quy trình vận hành, tháo lắp hoặc hoạt động của cơ cấu vũ khí.

3. Nguyên tắc quan sát

Người học quan sát tổng thể trước, sau đó xem từng khu vực có chú thích. Khi cần, có thể đối chiếu với hình ảnh trong bài học.

4. Kết quả cần đạt

Người học có thể nhận biết mô hình, phân biệt các nhóm chi tiết được đánh dấu và ghi nhớ tên gọi theo nội dung học tập.

GHI NHỚ

Mô phỏng là công cụ hỗ trợ học lý thuyết, không thay thế mẫu vật và sự hướng dẫn của cán bộ huấn luyện.
TEXT,
                    ],
                    [
                        'title' => 'Nhận diện qua hình ảnh chú thích',
                        'slug' => 'nhan-dien-hinh-anh',
                        'duration' => 7,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Biết đọc chú thích và liên hệ tên gọi với hình ảnh tương ứng.

1. Quan sát nhãn chú thích

Mỗi nhãn trong mô hình cần có tên gọi rõ ràng, thống nhất với giáo trình và không gây nhầm lẫn.

2. Liên hệ hình ảnh với nội dung

Khi chọn một nhãn, người học đọc phần giải thích tương ứng, sau đó đối chiếu với hình ảnh tổng thể.

3. Ghi nhớ vị trí tương đối

Chỉ ghi nhớ vị trí tương đối của nhóm chi tiết ở mức nhận biết hình ảnh. Không dùng mô hình để suy ra cách thao tác hoặc chức năng vận hành.

4. Tự kiểm tra

Sau khi quan sát, người học có thể thực hiện bài tập nhận diện tên gọi hoặc chọn đúng nhãn trên hình minh họa.

GHI NHỚ

Hình ảnh phải rõ ràng, chú thích dễ đọc và được kiểm tra nội dung trước khi đưa vào sử dụng.
TEXT,
                    ],
                    [
                        'title' => 'Ôn tập kiến thức bằng mô phỏng',
                        'slug' => 'on-tap-mo-phong',
                        'duration' => 6,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Củng cố kiến thức đã học bằng hoạt động quan sát và nhận diện.

1. Ôn tập theo nhóm nội dung

Ôn lại lịch sử, đặc điểm nhận biết, tên gọi nhóm bộ phận và quy tắc an toàn.

2. Bài tập nhận diện

Ứng dụng có thể hiển thị hình ảnh và yêu cầu người học chọn tên gọi tương ứng trong danh sách đáp án.

3. Phản hồi kết quả

Sau khi trả lời, hệ thống hiển thị đáp án và giải thích ngắn gọn để người học hiểu nội dung đúng.

4. Đánh giá tiến độ

Kết quả được sử dụng để xác định chủ đề đã hoàn thành và những nội dung cần ôn tập thêm.

GHI NHỚ

Ưu tiên hiểu đúng kiến thức, không chỉ ghi nhớ máy móc tên gọi.
TEXT,
                    ],
                ],
            ],
            [
                'title' => 'Kiểm tra, đánh giá',
                'slug' => 'kiem-tra-danh-gia',
                'description' => 'Ôn tập, củng cố và đánh giá mức độ tiếp thu kiến thức lý thuyết, nhận biết và an toàn.',
                'duration' => 25,
                'sort_order' => 6,
                'topics' => [
                    [
                        'title' => 'Ôn tập kiến thức chung',
                        'slug' => 'on-tap-kien-thuc-chung',
                        'duration' => 8,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Hệ thống lại những kiến thức cơ bản đã học trong các bài trước.

1. Nội dung lịch sử

Ôn lại nguồn gốc tên gọi AK, nhân vật gắn với thiết kế và các mốc lịch sử quan trọng.

2. Nội dung nhận biết

Ôn lại hình dáng tổng thể, tên gọi các nhóm bộ phận bên ngoài và nguyên tắc sử dụng hình ảnh chú thích.

3. Nội dung lý thuyết

Ôn lại những thuật ngữ cơ bản và ý nghĩa của chúng theo tài liệu học tập.

4. Cách tự đánh giá

Tự trả lời câu hỏi, đối chiếu đáp án và đọc lại phần giải thích đối với nội dung chưa nắm chắc.

GHI NHỚ

Cần hiểu nội dung và biết liên hệ giữa các chủ đề, không chỉ học thuộc từng câu chữ.
TEXT,
                    ],
                    [
                        'title' => 'Kiểm tra kiến thức an toàn',
                        'slug' => 'kiem-tra-kien-thuc-an-toan',
                        'duration' => 8,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Đánh giá mức độ ghi nhớ trách nhiệm cá nhân và nguyên tắc an toàn.

1. Nhận biết hành vi không an toàn

Phân biệt hành vi chấp hành nội quy với hành vi tự ý tiếp xúc, tác động hoặc xử lý trang bị ngoài nhiệm vụ.

2. Nhận biết tình huống bất thường

Xác định những tình huống cần báo cáo cán bộ phụ trách, không tự ý can thiệp.

3. Ý thức tổ chức kỷ luật

Hiểu vai trò của việc chấp hành mệnh lệnh, tuân thủ khu vực giới hạn và thực hiện đúng kế hoạch huấn luyện.

4. Đánh giá kết quả

Câu hỏi cần tập trung vào kiến thức an toàn, trách nhiệm và cách báo cáo theo quy định của đơn vị.

GHI NHỚ

An toàn là yêu cầu xuyên suốt, không phải nội dung chỉ học trong một buổi riêng lẻ.
TEXT,
                    ],
                    [
                        'title' => 'Tổng kết và định hướng ôn luyện',
                        'slug' => 'tong-ket-on-luyen',
                        'duration' => 9,
                        'content' => <<<'TEXT'
MỤC TIÊU HỌC TẬP

Tổng hợp kết quả học tập và xác định những nội dung cần tiếp tục củng cố.

1. Tổng hợp kiến thức

Hệ thống lại sáu nhóm nội dung: kiến thức chung, nhận biết cấu tạo, an toàn, lý thuyết, mô phỏng trực quan và kiểm tra đánh giá.

2. Đánh giá điểm mạnh

Xác định những chủ đề đã nắm chắc, có thể giải thích lại bằng lời của mình và nhận diện đúng qua hình ảnh.

3. Xác định nội dung cần bổ sung

Đọc lại những phần trả lời sai, ghi chú câu hỏi chưa rõ và trao đổi với cán bộ huấn luyện.

4. Định hướng học tập tiếp theo

Tiếp tục học theo chương trình của đơn vị. Những nội dung thực hành chuyên môn phải được tổ chức trực tiếp, đúng quy định và dưới sự hướng dẫn của người có thẩm quyền.

GHI NHỚ

Kết quả học tập tốt cần đi cùng ý thức kỷ luật, trách nhiệm và chấp hành nghiêm quy định an toàn.
TEXT,
                    ],
                ],
            ],
        ];

        foreach ($lessons as $lessonData) {
            $topics = $lessonData['topics'];
            unset($lessonData['topics']);

            $lesson = Lesson::updateOrCreate(
                ['slug' => $lessonData['slug']],
                array_merge($lessonData, ['is_active' => true])
            );
            $lesson->topics()->delete();    
            foreach ($topics as $index => $topicData) {
           $lesson->topics()->create([
    'title' => $topicData['title'],
    'slug' => $topicData['slug'],
    'content' => $topicData['content'],
    'duration' => $topicData['duration'],
    'sort_order' => $index + 1,
    'is_active' => true,
]);
            }
        }
    }
}
