$(function() {

    function fetchStudentProfile(pageNumber) {
        $.ajax({
            url: "http://localhost/school/admin.fusis/includes/modelViewControler/studentDetails.php",
            type: "GET",
            data: { page: pageNumber},
            dataType: 'json',
            success: function (res) {
                var data = res.data;
                var html = '';
                data.forEach(data => {
                    console.log(data);
                    $('.list-section').empty();
                    
                    html += `
                    <tr>
                        <td>${data.FirstName}</td>
                        <td>${data.LastName}</td>
                        <td>${data.GradeLevel}</td>
                        <td>${data.contact_number}</td>
                        <td>${data.student_school_id}</td>
                    </tr>
                    `;
                    
                });
                $('.list-section').append(html);
            }, 
            error : function (xhr, status, error) {
                console.log('an error occured while fetching the data: ${error}', error)
            }
        })
    }


    function generatePaginationLinks(totalPages, active) {
        var paginationList  = $('#pagination-list');
        paginationList.empty();

        paginationList.append(`<li class="page-item">
        <a href="" class="page-link" aria-label="previous" id="prev-page"  data-page="${active}">
          <span aria-hidden="true">&laquo;</span>
          <span class="sr-only">Previous</span>
        </a>
      </li>`);

      for (let i = 1; i < totalPages; i++) {
        paginationList.append(`<li class="page-item">
        <a href="" class="page-link" aria-label="previous" data-page="${i}">
          ${i}
        </a>
      </li>`)
        
      }

      paginationList.append(`<li class="page-item">
      <a href="" class="page-link" aria-label="next" id="next-page" data-page="${active}">
        <span aria-hidden="true">&raquo;</span>
        <span class="sr-only">Next</span>
      </a>
    </li>`)
        
    }
    fetchStudentProfile(1);
    generatePaginationLinks(3,2);
   

    $('#pagination-list').on('click', 'a.page-link', function (e) {
        e.preventDefault();
        var pageNumber  = $(this).data('page');
        generatePaginationLinks(3,pageNumber);
        fetchStudentProfile(pageNumber);
    })

    $('#pagination-list').on('click', 'a#prev-page', function (e) {
        e.preventDefault();
        
        var currentPage  = parseInt($(this).attr('data-page'));
        var previousPage = currentPage -1;
        if (previousPage > 0) {
            generatePaginationLinks(3,previousPage);

            fetchStudentProfile(previousPage)
        }
    })

    $('#pagination-list').on('click', 'a#next-page', function (e) {
        e.preventDefault();
        var currentPage = parseInt($(this).data('page'));
        var nextPage = currentPage + 1;
        var totalPage = $('#pagination-list li').length - 2;

        if (nextPage <= totalPage) {
            generatePaginationLinks(3,nextPage);
            fetchStudentProfile(nextPage);
        }
    })
    
    
})