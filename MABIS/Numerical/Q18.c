#include <stdio.h>
#include <conio.h>
#include <math.h>

int main()
{
    int n, i;
    float x, y, h, xn;
    float y1, y2, y3, y4;

    printf("Enter initial values of x&y: ");
    scanf("%f %f", &x, &y);

    printf("Enter the value of x to find y: ");
    scanf("%f", &xn);

    printf("Enter step size: ");
    scanf("%f", &h);

    n = (int)((xn - x) / h);

    for(i = 1; i <= n; i++)
    {
        y1 = x + y;       // First derivative (y')
        y2 = 1 + y1;      // Second derivative (y'')
        y3 = y2;          // Third derivative (y''')
        y4 = y3;          // Fourth derivative (y'''')

        y = y + h * y1 
              + (h * h / 2) * y2 
              + (h * h * h / 6) * y3 
              + (h * h * h * h / 24) * y4;

        x = x + h;
    }

    printf("value of y at x = %.4f is %.4f", xn, y);

    getch();
    return 0;
}

