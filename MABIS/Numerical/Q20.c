#include <stdio.h>
#include <conio.h>

// Function defining dy/dx = f(x,y)
float f(float x, float y) {
    return x * y;
}

int main() {
    float x, y, h, xn, yp, k1, k2;
    int i, n;

    printf("Enter initial values of x and y:\n");
    scanf("%f %f", &x, &y);

    printf("Enter the value of x to find y:\n");
    scanf("%f", &xn);

    printf("Enter step size:\n");
    scanf("%f", &h);

    // Calculate number of steps
    n = (int)((xn - x) / h);

    // Heun's Method
    for (i = 1; i <= n; i++) {
        k1 = f(x, y);

        yp = y + h * k1;

        k2 = f(x + h, yp);

        y = y + (h / 2) * (k1 + k2);

        x = x + h;
    }

    printf("\nValue of y at x = %.4f is %.4f\n", xn, y);

    getch();
    return 0;
}
