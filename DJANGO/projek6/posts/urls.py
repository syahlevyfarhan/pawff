from django.urls import path
from django.contrib.auth.views import LoginView, LogoutView

from .views import (
    PostList,
    PostDetail,
    PostCreate,
    PostUpdate,
    PostDelete,
    RegisterView,
    DashboardView,
)

urlpatterns = [

    # Home
    path(
        "",
        PostList.as_view(),
        name="home"
    ),

    # Dashboard
    path(
        "dashboard/",
        DashboardView.as_view(),
        name="dashboard"
    ),

    # Detail Post
    path(
        "post/<int:pk>/",
        PostDetail.as_view(),
        name="detail"
    ),

    # Tambah Post
    path(
        "create/",
        PostCreate.as_view(),
        name="create"
    ),

    # Edit Post
    path(
        "edit/<int:pk>/",
        PostUpdate.as_view(),
        name="edit"
    ),

    # Hapus Post
    path(
        "delete/<int:pk>/",
        PostDelete.as_view(),
        name="delete"
    ),

    # Login
    path(
        "login/",
        LoginView.as_view(
            template_name="login.html"
        ),
        name="login"
    ),

    # Logout
    path(
        "logout/",
        LogoutView.as_view(),
        name="logout"
    ),

    # Register
    path(
        "register/",
        RegisterView.as_view(),
        name="register"
    ),

]