<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Blog extends MX_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function index()
	{
		redirect('blog/view');
	}

	// List blog posts with pagination
	public function view()
	{
		$this->load->library('pagination');
		$this->load->helper('text');

		$per_page = 6;
		$config['base_url'] = site_url('blog/view');
		$config['total_rows'] = (int) $this->db->count_all('blog');
		$config['per_page'] = $per_page;
		$config['uri_segment'] = 3;
		$config['num_links'] = 3;
		$config['full_tag_open'] = '<ul class="styled-pagination clearfix text-center">';
		$config['full_tag_close'] = '</ul>';

		$this->pagination->initialize($config);

		$page = (int) $this->uri->segment(3);
		if ($page < 0) $page = 0;

		$this->db->order_by('b_id', 'desc');
		$data['query'] = $this->db->get('blog', $config['per_page'], $page)->result();
		$data['total'] = $config['total_rows'];

		$data['title'] = 'Official Blog of ' . ($this->comp['company3'] ?? 'Top3incity');
		$data['description'] = 'Latest blog of ' . ($this->comp['company3'] ?? 'Top3incity');
		$data['module'] = 'blog';
		$data['view_file'] = 'blog';
        $data['bg_url'] = base_url('assets/images/blog/Top3incity.jpg');


		echo Modules::run('template/layout2', $data);
	}

	// Read single post: /blog/read/{slug}/{id}
	public function read($slug = '', $bid = null)
	{
		$this->load->helper('text');
		$bid = (int) $bid;
		if (!$bid) { show_404(); return; }

		$blg = $this->db->where('b_id', $bid)->get('blog');
		if ($blg->num_rows() == 0) { show_404(); return; }

		// increment views
		$this->db->where('b_id', $bid)->set('views', 'views+1', FALSE)->update('blog');

		$row = $blg->row();
		$data['query'] = [$row];
		$data['title'] = ucfirst($row->title);
		$data['description'] = word_limiter(strip_tags($row->description), 200);
		$data['img'] = !empty($row->image) ? base_url('assets/images/blog.Top3incity.jpeg/'.$row->image) : base_url('assets/images/blog/Top3incity.jpg');
         $data['bg_url'] = base_url('assets/images/blog/Top3incity.jpg');
		$data['module'] = 'blog';
		$data['view_file'] = 'view';

		echo Modules::run('template/layout2', $data);
	}

}

