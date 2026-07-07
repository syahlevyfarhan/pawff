from django.contrib.auth import login
from django.contrib.auth.forms import UserCreationForm
from django.contrib.auth.mixins import (
    LoginRequiredMixin,
    UserPassesTestMixin,
)
from django.contrib.auth.models import User
from django.shortcuts import redirect
from django.urls import reverse_lazy
from django.views.generic import (
    ListView,
    DetailView,
    CreateView,
    UpdateView,
    DeleteView,
    TemplateView,
)

from .forms import PostForm, CommentForm
from .models import Post, Comment


class PostList(ListView):
    model = Post
    template_name = "post_list.html"
    context_object_name = "posts"
    paginate_by = 5

    def get_queryset(self):
        query = self.request.GET.get("q")

        if query:
            return Post.objects.filter(
                title__icontains=query
            ).order_by("-created_at")

        return Post.objects.all().order_by("-created_at")

    def get_context_data(self, **kwargs):
        context = super().get_context_data(**kwargs)

        context["total_posts"] = Post.objects.count()
        context["total_users"] = User.objects.count()
        context["total_comments"] = Comment.objects.count()

        return context


class PostDetail(DetailView):
    model = Post
    template_name = "post_detail.html"

    def get_context_data(self, **kwargs):
        context = super().get_context_data(**kwargs)

        context["comments"] = self.object.comments.all().order_by("-created_at")
        context["comment_form"] = CommentForm()

        return context

    def post(self, request, *args, **kwargs):

        self.object = self.get_object()

        if not request.user.is_authenticated:
            return redirect("login")

        form = CommentForm(request.POST)

        if form.is_valid():

            comment = form.save(commit=False)

            comment.post = self.object
            comment.author = request.user

            comment.save()

        return redirect("detail", pk=self.object.pk)


class PostCreate(LoginRequiredMixin, CreateView):
    model = Post
    form_class = PostForm
    template_name = "post_form.html"
    success_url = reverse_lazy("home")

    def form_valid(self, form):
        form.instance.author = self.request.user
        return super().form_valid(form)


class PostUpdate(
    LoginRequiredMixin,
    UserPassesTestMixin,
    UpdateView
):
    model = Post
    form_class = PostForm
    template_name = "post_form.html"
    success_url = reverse_lazy("home")

    def test_func(self):
        post = self.get_object()
        return self.request.user == post.author


class PostDelete(
    LoginRequiredMixin,
    UserPassesTestMixin,
    DeleteView
):
    model = Post
    template_name = "post_delete.html"
    success_url = reverse_lazy("home")

    def test_func(self):
        post = self.get_object()
        return self.request.user == post.author


class RegisterView(CreateView):
    form_class = UserCreationForm
    template_name = "register.html"

    def form_valid(self, form):
        user = form.save()

        login(self.request, user)

        return super().form_valid(form)

    def get_success_url(self):
        return reverse_lazy("home")


class DashboardView(LoginRequiredMixin, TemplateView):
    template_name = "dashboard.html"

    def get_context_data(self, **kwargs):

        context = super().get_context_data(**kwargs)

        context["total_posts"] = Post.objects.count()
        context["total_users"] = User.objects.count()
        context["total_comments"] = Comment.objects.count()

        context["latest_posts"] = Post.objects.order_by("-created_at")[:5]

        context["latest_comments"] = Comment.objects.order_by("-created_at")[:5]

        return context