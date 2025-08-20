<div class="left_sidebar card">

    <!-- childcategor  -->
    <div class="sidebar_category">
        <nav class="sidebar">
            <ul class="nav flex-column" id="nav_accordion">
                <li class="nav-item has-submenu">
                    <a class="nav-link" href="#">
                        Child Category
                        <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <ul class="submenu">

                        @foreach ($childcatwise as $row)
                            <li class="child">
                                <a class="nav-child"
                                    href="{{ route('child.product.view', $row->childcategory_slug) }}"><i
                                        class="fa-regular fa-square-check"></i>{{ $row->childcategory_name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</div>
